<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use App\Notifications\BookingAccepted;
use App\Notifications\NewBookingRequest;
use Tests\TestCase;

class SkillSwapTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true; // rôles, catégories, 1 admin, 6 étudiants, offres et séances de test

    private function user(string $name): User
    {
        return User::where('email', $name.'@skillswap.tn')->firstOrFail();
    }

    private function offerOf(string $teacher): Offer
    {
        return $this->user($teacher)->offers()->firstOrFail();
    }

    // ---------- Pages publiques
    public function test_public_pages_are_displayed(): void
    {
        $this->get('/')->assertOk()->assertSee('Montage vidéo pour débutants');
        $this->get('/offres')->assertOk()->assertSee('Algorithmique en Python');
        $this->get('/offres/'.$this->offerOf('sara')->id)->assertOk()->assertSee('Réserver une séance');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_offers_can_be_searched_and_filtered(): void
    {
        $this->get('/offres?q=guitare')->assertOk()->assertSee('Initiation à la guitare')->assertDontSee('Algorithmique en Python');

        $design = Category::where('name', 'Design')->first();
        $this->get('/offres?category='.$design->id)->assertSee('Montage vidéo pour débutants')->assertDontSee('Initiation à la guitare');
        $this->get('/offres?level=Avanc%C3%A9')->assertSee('Aucune offre trouvée');

        // note minimale (combinée à une recherche) : seules les offres bien notées restent
        $this->get('/offres?rating=4.5')->assertOk()->assertSee('Montage vidéo pour débutants')->assertSee('Conversation en anglais')->assertDontSee('Initiation à la guitare');
        $this->get('/offres?q=an&rating=4.5')->assertOk();
    }

    // ---------- Authentification et rôles
    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/etudiant/tableau-de-bord')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_single_login_redirects_by_role(): void
    {
        $this->post('/login', ['email' => 'sara@skillswap.tn', 'password' => 'password'])->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertRedirect(route('student.dashboard'));
        $this->post('/logout');

        $this->post('/login', ['email' => 'admin@skillswap.tn', 'password' => 'password'])->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertRedirect(route('admin.dashboard'));
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->from('/login')->post('/login', ['email' => 'sara@skillswap.tn', 'password' => 'faux'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_roles_are_separated(): void
    {
        $this->actingAs($this->user('sara'))->get('/admin')->assertForbidden();
        $this->actingAs(User::where('email', 'admin@skillswap.tn')->first())->get('/etudiant/tableau-de-bord')->assertForbidden();
    }

    public function test_registration_creates_a_student_with_welcome_credits(): void
    {
        $this->post('/register', [
            'name' => 'Nadia Test', 'email' => 'nadia@test.tn', 'password' => 'Secret123!', 'password_confirmation' => 'Secret123!', 'skill' => 'Photographie',
        ])->assertRedirect('/dashboard');

        $user = User::where('email', 'nadia@test.tn')->firstOrFail();
        $this->assertSame(3, $user->credits);
        $this->assertTrue($user->hasRole('student'));
        $this->assertFalse($user->hasRole('admin'));
        $this->assertDatabaseHas('transactions', ['user_id' => $user->id, 'amount' => 3, 'type' => 'welcome']);
        $this->assertSame('Photographie', $user->taughtSkills()->first()->name);
        $this->assertSame(1, User::role('admin')->count()); // un seul administrateur
    }

    public function test_registration_cannot_choose_a_role(): void
    {
        $this->post('/register', [
            'name' => 'Pirate', 'email' => 'pirate@test.tn', 'password' => 'Secret123!', 'password_confirmation' => 'Secret123!', 'skill' => 'X', 'role' => 'admin',
        ]);

        $this->assertFalse(User::where('email', 'pirate@test.tn')->first()->hasRole('admin'));
    }

    public function test_suspended_user_is_logged_out(): void
    {
        $sara = $this->user('sara');
        $sara->update(['status' => 'suspended']);

        $this->actingAs($sara)->get('/etudiant/tableau-de-bord')->assertRedirect('/login');
        $this->assertGuest();
    }

    // ---------- Pages de l'espace étudiant et admin
    public function test_all_student_pages_load(): void
    {
        $this->actingAs($this->user('sara'));

        foreach (['dashboard', 'profile', 'offers', 'sessions', 'booking', 'credits', 'reviews', 'reports'] as $page) {
            $this->get(route('student.'.$page))->assertOk();
        }
    }

    public function test_all_admin_pages_load(): void
    {
        $this->actingAs(User::where('email', 'admin@skillswap.tn')->first());

        foreach (['dashboard', 'users', 'moderation', 'reports', 'categories'] as $page) {
            $this->get(route('admin.'.$page))->assertOk();
        }
    }

    // ---------- Offres
    public function test_student_manages_own_offers_only(): void
    {
        $sara = $this->user('sara');
        $this->actingAs($sara);

        $this->post(route('student.offers.store'), [
            'title' => 'Photographie mobile', 'skill' => 'Photographie', 'level' => 'Débutant', 'duration' => 2, 'description' => 'Cadrage et lumière.',
        ])->assertRedirect(route('student.offers'));
        $offer = Offer::where('title', 'Photographie mobile')->firstOrFail();
        $this->assertSame($sara->id, $offer->user_id);

        $this->put(route('student.offers.update', $offer), [
            'title' => 'Photographie avancée', 'skill' => 'Photographie', 'level' => 'Avancé', 'duration' => 2, 'description' => 'Retouche.',
        ])->assertRedirect();
        $this->assertSame('Photographie avancée', $offer->fresh()->title);

        // l'offre d'un autre étudiant est protégée par la policy
        $other = $this->offerOf('yassine');
        $this->put(route('student.offers.update', $other), ['title' => 'Piratage', 'skill' => 'X', 'level' => 'Débutant', 'duration' => 1, 'description' => 'x'])->assertForbidden();
        $this->delete(route('student.offers.destroy', $other))->assertForbidden();

        $this->delete(route('student.offers.destroy', $offer))->assertRedirect();
        $this->assertDatabaseMissing('offers', ['id' => $offer->id]);
    }

    public function test_offer_validation_errors(): void
    {
        $this->actingAs($this->user('sara'))->post(route('student.offers.store'), ['title' => 'ab'])->assertSessionHasErrors(['title', 'skill', 'level', 'duration', 'description']);
    }

    // ---------- Séances et crédits
    private function book(User $learner, Offer $offer, string $mode = 'online'): Booking
    {
        $this->actingAs($learner)->post(route('student.bookings.store'), [
            'offer_id' => $offer->id, 'date' => now()->addDays(3)->toDateString(), 'time' => '10:00', 'mode' => $mode, 'message' => 'Bonjour',
        ])->assertRedirect(route('student.sessions'));

        return Booking::latest('id')->first();
    }

    private function acceptData(array $extra = []): array
    {
        return $extra + ['zoom_link' => 'https://zoom.us/j/123456789', 'document' => UploadedFile::fake()->create('revision.pdf', 100, 'application/pdf')];
    }

    public function test_offer_has_no_mode_zoom_or_pdf(): void
    {
        $this->assertFalse(Schema::hasColumn('offers', 'zoom_link'));
        $this->assertFalse(Schema::hasColumn('offers', 'campus_place'));
        $this->assertFalse(Schema::hasTable('offer_resources'));
        $this->assertTrue(Schema::hasColumns('bookings', ['mode', 'zoom_link', 'document_path']));
    }

    public function test_online_booking_requires_zoom_and_pdf_then_learner_receives_both(): void
    {
        Storage::fake('local');
        Notification::fake();
        $learner = $this->user('omar');
        $teacher = $this->user('amal');
        $booking = $this->book($learner, $this->offerOf('amal'), 'online');
        Notification::assertSentTo($teacher, NewBookingRequest::class);
        $this->assertSame('online', $booking->mode);

        // sans lien Zoom ou sans PDF : refus de validation, la demande reste en attente
        $this->actingAs($teacher)->post(route('student.bookings.accept', $booking), ['document' => UploadedFile::fake()->create('r.pdf', 50, 'application/pdf')])->assertSessionHasErrors('zoom_link');
        $this->actingAs($teacher)->post(route('student.bookings.accept', $booking), ['zoom_link' => 'https://zoom.us/j/1'])->assertSessionHasErrors('document');
        $this->assertSame('pending', $booking->fresh()->status);

        $this->actingAs($teacher)->post(route('student.bookings.accept', $booking), $this->acceptData())->assertSessionHasNoErrors();
        $booking = $booking->fresh();
        $this->assertSame('accepted', $booking->status);
        $this->assertSame('https://zoom.us/j/123456789', $booking->zoom_link);
        Storage::disk('local')->assertExists($booking->document_path);
        Notification::assertSentTo($learner, BookingAccepted::class);

        // l'apprenant télécharge le PDF ; un tiers non
        $this->actingAs($learner)->get(route('student.bookings.document', $booking))->assertOk();
        $this->actingAs($this->user('sara'))->get(route('student.bookings.document', $booking))->assertForbidden();
    }

    public function test_campus_booking_needs_only_the_pdf(): void
    {
        Storage::fake('local');
        Notification::fake();
        $learner = $this->user('omar');
        $teacher = $this->user('amal');
        $booking = $this->book($learner, $this->offerOf('amal'), 'campus');

        $this->actingAs($teacher)->post(route('student.bookings.accept', $booking), [
            'zoom_link' => 'https://zoom.us/j/ignore', 'document' => UploadedFile::fake()->create('revision.pdf', 80, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $booking = $booking->fresh();
        $this->assertSame('accepted', $booking->status);
        $this->assertNull($booking->zoom_link);          // pas de Zoom sur le campus
        $this->assertNotNull($booking->document_path);   // mais le PDF est bien envoyé
        Notification::assertSentTo($learner, BookingAccepted::class);
    }

    public function test_full_booking_flow_transfers_credits(): void
    {
        Storage::fake('local');
        $learner = $this->user('omar');   // 3 crédits
        $teacher = $this->user('amal');   // 4 crédits (séance terminée dans le seeder)
        $offer = $this->offerOf('amal');
        $learnerBefore = $learner->credits;
        $teacherBefore = $teacher->credits;

        $booking = $this->book($learner, $offer);
        $this->assertSame('pending', $booking->status);

        // seul l'enseignant répond
        $this->post(route('student.bookings.accept', $booking), $this->acceptData())->assertForbidden();

        $this->actingAs($teacher)->post(route('student.bookings.accept', $booking), $this->acceptData())->assertRedirect();
        $this->assertSame('accepted', $booking->fresh()->status);

        $this->actingAs($teacher)->post(route('student.bookings.complete', $booking))->assertRedirect();
        $this->assertSame('completed', $booking->fresh()->status);
        $this->assertSame($learnerBefore - 1, $learner->fresh()->credits);
        $this->assertSame($teacherBefore + 1, $teacher->fresh()->credits);
        $this->assertDatabaseHas('transactions', ['user_id' => $learner->id, 'booking_id' => $booking->id, 'amount' => -1, 'type' => 'spent']);
        $this->assertDatabaseHas('transactions', ['user_id' => $teacher->id, 'booking_id' => $booking->id, 'amount' => 1, 'type' => 'earned']);

        // confirmer deux fois est impossible
        $this->actingAs($teacher)->post(route('student.bookings.complete', $booking))->assertForbidden();

        // l'apprenant laisse un avis, une seule fois
        $this->actingAs($learner)->post(route('student.reviews.store', $booking), ['rating' => 5, 'comment' => 'Super'])->assertRedirect();
        $this->assertDatabaseHas('reviews', ['booking_id' => $booking->id, 'rating' => 5]);
        $this->actingAs($learner)->post(route('student.reviews.store', $booking), ['rating' => 1])->assertForbidden();
        // et l'enseignant ne peut pas noter sa propre séance
        $this->actingAs($teacher)->post(route('student.reviews.store', $booking), ['rating' => 5])->assertForbidden();
    }

    public function test_booking_is_refused_when_balance_is_insufficient(): void
    {
        $learner = $this->user('omar');
        $learner->update(['credits' => 0]);

        $this->actingAs($learner)->post(route('student.bookings.store'), [
            'offer_id' => $this->offerOf('amal')->id, 'date' => now()->addDay()->toDateString(), 'time' => '10:00', 'mode' => 'online',
        ])->assertSessionHas('error');

        $this->assertDatabaseMissing('bookings', ['learner_id' => $learner->id, 'offer_id' => $this->offerOf('amal')->id, 'scheduled_at' => now()->addDay()->toDateString().' 10:00:00']);
    }

    public function test_cannot_book_own_offer_or_in_the_past(): void
    {
        $sara = $this->user('sara');

        $this->actingAs($sara)->post(route('student.bookings.store'), ['offer_id' => $this->offerOf('sara')->id, 'date' => now()->addDay()->toDateString(), 'time' => '10:00', 'mode' => 'online'])
            ->assertSessionHas('error');
        $this->actingAs($sara)->post(route('student.bookings.store'), ['offer_id' => $this->offerOf('amal')->id, 'date' => now()->subDay()->toDateString(), 'time' => '10:00', 'mode' => 'online'])
            ->assertSessionHasErrors('date');
    }

    public function test_cancel_and_refuse_rules(): void
    {
        $learner = $this->user('omar');
        $teacher = $this->user('yassine');
        $booking = $this->book($learner, $this->offerOf('yassine'));

        $this->actingAs($this->user('nour'))->post(route('student.bookings.cancel', $booking))->assertForbidden(); // étranger à la séance
        $this->actingAs($teacher)->post(route('student.bookings.refuse', $booking))->assertRedirect();
        $this->assertSame('refused', $booking->fresh()->status);
        $this->actingAs($learner)->post(route('student.bookings.cancel', $booking))->assertForbidden(); // déjà refusée
    }

    // ---------- Signalements et administration
    public function test_report_flow_with_admin_actions(): void
    {
        $offer = $this->offerOf('rami');
        $this->actingAs($this->user('sara'))->post(route('student.reports.store'), [
            'target' => 'offer:'.$offer->id, 'reason' => 'Spam', 'description' => 'Offre qui ressemble à du spam.',
        ])->assertRedirect(route('student.reports'));
        $report = Report::firstOrFail();
        $this->assertSame('pending', $report->status);

        $admin = User::where('email', 'admin@skillswap.tn')->first();
        $this->actingAs($admin)->post(route('admin.reports.handle', [$report, 'hide']))->assertRedirect();
        $this->assertFalse($offer->fresh()->is_visible);
        $this->assertSame('handled', $report->fresh()->status);
        $this->get('/offres/'.$offer->id)->assertNotFound();
        $this->get('/offres')->assertDontSee('Initiation à la guitare');

        // un signalement déjà traité ne se retraite pas
        $this->post(route('admin.reports.handle', [$report, 'suspend']))->assertForbidden();
    }

    public function test_admin_can_suspend_a_user_but_never_an_admin(): void
    {
        $admin = User::where('email', 'admin@skillswap.tn')->first();
        $nour = $this->user('nour');

        $this->actingAs($admin)->patch(route('admin.users.status', $nour))->assertRedirect();
        $this->assertSame('suspended', $nour->fresh()->status);
        $this->patch(route('admin.users.status', $nour))->assertRedirect();
        $this->assertSame('active', $nour->fresh()->status);
        $this->patch(route('admin.users.status', $admin))->assertForbidden();
    }

    public function test_admin_moderates_reviews_and_offers(): void
    {
        $admin = User::where('email', 'admin@skillswap.tn')->first();
        $review = Review::firstOrFail();

        $this->actingAs($admin)->patch(route('admin.moderation.reviews.toggle', $review))->assertRedirect();
        $this->assertFalse($review->fresh()->is_visible);

        $offer = $this->offerOf('omar');
        $this->delete(route('admin.moderation.offers.destroy', $offer))->assertRedirect();
        $this->assertDatabaseMissing('offers', ['id' => $offer->id]);
    }

    public function test_admin_manages_categories(): void
    {
        $this->actingAs(User::where('email', 'admin@skillswap.tn')->first());

        $this->post(route('admin.categories.store'), ['name' => 'Sport', 'description' => 'Fitness'])->assertRedirect();
        $category = Category::where('name', 'Sport')->firstOrFail();

        $this->post(route('admin.categories.store'), ['name' => 'Sport'])->assertSessionHasErrors('name'); // doublon refusé
        $this->put(route('admin.categories.update', $category), ['name' => 'Sports', 'description' => 'x'])->assertRedirect();
        $this->put(route('admin.categories.update', $category), ['name' => 'Sports'])->assertRedirect(); // son propre nom reste autorisé
        $this->assertSame('Sports', $category->fresh()->name);

        $this->delete(route('admin.categories.destroy', $category))->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);

        // un étudiant ne peut pas gérer les catégories
        $this->actingAs($this->user('sara'))->post(route('admin.categories.store'), ['name' => 'Piratage'])->assertForbidden();
    }

    public function test_profile_and_skills_can_be_updated(): void
    {
        $sara = $this->user('sara');
        $this->actingAs($sara)->put(route('student.profile.update'), ['name' => 'Sara B.A.', 'email' => 'sara@skillswap.tn', 'field_of_study' => 'GI', 'bio' => 'Salut'])->assertRedirect();
        $this->assertSame('Sara B.A.', $sara->fresh()->name);

        $this->post(route('student.skills.store'), ['name' => 'Python', 'type' => 'learn'])->assertRedirect();
        $skill = $sara->learnedSkills()->first();
        $this->assertSame('Python', $skill->name);
        $this->delete(route('student.skills.destroy', $skill))->assertRedirect();
        $this->assertSame(0, $sara->learnedSkills()->count());
    }
}
