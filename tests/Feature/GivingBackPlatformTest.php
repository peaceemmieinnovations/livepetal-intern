<?php
use App\Enums\CommunityPostType;
use App\Models\CommunityComment;
use App\Models\CommunityPost;
use App\Models\Opportunity;
use App\Models\Project;
use App\Models\StudentExperience;
use App\Models\StudentProfile;
use Livewire\Livewire;

it('shows only published student experiences', function () {
    StudentExperience::factory()->create(['title' => 'Published Experience']);
    StudentExperience::factory()->create(['title' => 'Pending Experience', 'status' => 'pending', 'published_at' => null]);
    $this->get(route('stories.index'))->assertOk()->assertSee('Published Experience')->assertDontSee('Pending Experience');
});

it('shows verified public projects and open opportunities', function () {
    Project::factory()->portfolioReady()->create(['name' => 'Verified Showcase Product']);
    Opportunity::factory()->create(['title' => 'Open Free Opportunity']);
    $this->get(route('products.index'))->assertOk()->assertSee('Verified Showcase Product');
    $this->get(route('opportunities.index'))->assertOk()->assertSee('Open Free Opportunity');
});

it('lists only opted-in public talent for hire', function () {
    StudentProfile::factory()->public()->create(['hire_available' => true, 'hire_headline' => 'Laravel Builder']);
    StudentProfile::factory()->public()->create(['hire_available' => false, 'hire_headline' => 'Hidden Talent']);
    $this->get(route('hire'))->assertOk()->assertSee('Laravel Builder')->assertDontSee('Hidden Talent');
});

it('lets question author accept one answer and solves post', function () {
    $post = CommunityPost::factory()->create(['post_type' => CommunityPostType::Question]);
    $answer = CommunityComment::factory()->create(['community_post_id' => $post->id]);
    Livewire::actingAs($post->author)->test('pages::community-show', ['post' => $post])->call('acceptAnswer', $answer->id);
    expect($answer->fresh()->is_accepted)->toBeTrue()->and($post->fresh()->is_solved)->toBeTrue();
});
