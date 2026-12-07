<?php

use App\Mail\PublicContactMessage;
use App\Models\BlogArticle;
use App\Models\SchoolSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

it('shows the public landing page and account links', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Management School')
        ->assertSee('La gestion scolaire, simplement et efficacement.')
        ->assertSee(route('login'))
        ->assertSee(route('register'))
        ->assertSee('Fonctionnalités')
        ->assertSee('Contact');
});

it('sends public contact messages to the configured school email', function () {
    Mail::fake();
    SchoolSetting::firstOrFail()->update(['email' => 'contact@ecole.test']);

    $this->post(route('contact.store'), [
        'name' => 'Awa Diallo',
        'email' => 'awa@example.test',
        'phone' => '770000000',
        'subject' => 'Présentation',
        'message' => 'Je souhaite en savoir plus.',
    ])->assertRedirect(route('home').'#contact')
        ->assertSessionHas('contact_status');

    Mail::assertSent(PublicContactMessage::class, fn (PublicContactMessage $mail) => $mail->hasTo('contact@ecole.test')
        && $mail->contact['email'] === 'awa@example.test');
});

it('requires a school contact email before accepting messages', function () {
    $this->from(route('home'))
        ->post(route('contact.store'), [
            'name' => 'Awa Diallo',
            'email' => 'awa@example.test',
            'subject' => 'Présentation',
            'message' => 'Je souhaite en savoir plus.',
        ])
        ->assertSessionHasErrors('contact');
});

it('publishes searchable public blog articles and keeps drafts private', function () {
    $author = User::factory()->create();
    $published = BlogArticle::create([
        'author_id' => $author->id,
        'title' => 'Bien préparer la rentrée',
        'slug' => 'preparer-la-rentree',
        'category' => 'Conseils',
        'excerpt' => 'Quelques étapes utiles.',
        'body' => 'Organisez les dossiers et les plannings.',
        'status' => 'published',
        'published_at' => now()->subMinute(),
    ]);
    BlogArticle::create([
        'author_id' => $author->id,
        'title' => 'Article interne',
        'slug' => 'article-interne',
        'category' => 'Interne',
        'body' => 'Brouillon privé.',
        'status' => 'draft',
    ]);

    $this->get(route('blog.index', ['search' => 'rentrée', 'category' => 'Conseils']))
        ->assertOk()
        ->assertSee('Bien préparer la rentrée')
        ->assertDontSee('Article interne');

    $this->get(route('blog.show', $published->slug))
        ->assertOk()
        ->assertSee('Organisez les dossiers et les plannings.');
});

it('lets only administrators manage blog articles', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);

    $this->actingAs($teacher)
        ->get(route('admin.blog.index'))
        ->assertForbidden();

    $administrator = User::factory()->create(['role' => 'administrator']);
    $this->actingAs($administrator)
        ->post(route('admin.blog.store'), [
            'title' => 'Conseils pour une rentrée réussie',
            'category' => 'Conseils',
            'excerpt' => 'Bien démarrer l’année scolaire.',
            'body' => 'Préparez vos classes et vos équipes.',
            'status' => 'published',
            'published_at' => now()->format('Y-m-d\TH:i'),
        ])
        ->assertRedirect(route('admin.blog.index'));

    $this->assertDatabaseHas('blog_articles', [
        'slug' => 'conseils-pour-une-rentree-reussie',
        'author_id' => $administrator->id,
        'status' => 'published',
    ]);
});
