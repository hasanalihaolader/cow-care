<?php

namespace Tests\Feature;

use App\Models\Cow;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CowTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Lali',
            'gender' => 'female',
            'breed' => 'Friesian',
            'birth_date' => '2024-03-01',
            'current_weight' => 420.5,
            'source' => 'born',
            'status' => 'active',
        ], $overrides);
    }

    public function test_guests_are_redirected(): void
    {
        $this->get('/cows')->assertRedirect('/login');
    }

    public function test_cow_numbers_are_generated_sequentially(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/cows', $this->payload())->assertRedirect();
        $this->actingAs($user)->post('/cows', $this->payload(['name' => 'Kalu']))->assertRedirect();

        $this->assertSame(['CC-0001', 'CC-0002'], Cow::orderBy('id')->pluck('number')->all());
    }

    public function test_store_redirects_to_show_with_onboarding_and_records_first_weight(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/cows', $this->payload());

        $cow = Cow::firstOrFail();
        $response->assertRedirect("/cows/{$cow->id}")->assertSessionHas('onboarding', true);
        $this->assertSame(1, $cow->weightRecords()->count());

        $this->actingAs($user)->withSession(['onboarding' => true])->get("/cows/{$cow->id}")
            ->assertOk()
            ->assertSee('Lali - ');
    }

    public function test_onboarding_wizard_saves_milk_deworming_and_diseases(): void
    {
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->post("/cows/{$cow->id}/onboarding", [
            'dam_milk_avg' => 14.5,
            'sire_milk_avg' => 12,
            'dewormed' => 'yes',
            'deworm_date' => '2026-10-01',
            'deworm_medicine' => 'Albendazole',
            'has_disease' => 'yes',
            'diseases' => [
                ['name' => 'Mastitis', 'date' => '2026-05-02', 'note' => 'treated'],
                ['name' => 'Foot rot'],
            ],
        ])->assertRedirect("/cows/{$cow->id}");

        $cow->refresh();
        $this->assertSame('14.5', $cow->dam_milk_avg);
        $this->assertSame('12.0', $cow->sire_milk_avg);

        $deworm = $cow->healthRecords()->where('type', 'deworming')->firstOrFail();
        $this->assertSame('Albendazole', $deworm->title);
        $this->assertSame('2027-02-01', $deworm->next_due_date->toDateString());
        $this->assertSame(2, $cow->healthRecords()->where('type', 'disease')->count());
    }

    public function test_onboarding_with_no_answers_creates_no_records(): void
    {
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->post("/cows/{$cow->id}/onboarding", ['dewormed' => 'no', 'has_disease' => 'no'])
            ->assertRedirect();

        $this->assertSame(0, $cow->healthRecords()->count());
    }

    public function test_deworm_date_required_when_dewormed(): void
    {
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->post("/cows/{$cow->id}/onboarding", ['dewormed' => 'yes', 'has_disease' => 'no'])
            ->assertSessionHasErrors('deworm_date');
    }

    public function test_validation_rejects_bad_input(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/cows', $this->payload(['breed' => 'Unicorn', 'birth_date' => '2999-01-01', 'current_weight' => 0]))
            ->assertSessionHasErrors(['breed', 'birth_date', 'current_weight']);

        $this->assertDatabaseCount('cows', 0);
    }

    public function test_parents_must_match_gender(): void
    {
        $user = User::factory()->create();
        $bull = Cow::create($this->payload(['name' => 'Bull', 'gender' => 'male']));

        $this->actingAs($user)->post('/cows', $this->payload(['dam_id' => $bull->id]))->assertSessionHasErrors('dam_id');
        $this->actingAs($user)->post('/cows', $this->payload(['sire_id' => $bull->id]))->assertSessionHasNoErrors();
    }

    public function test_updating_weight_adds_weight_record_and_weight_records_sync_current(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/cows', $this->payload());
        $cow = Cow::firstOrFail();

        $this->actingAs($user)->put("/cows/{$cow->id}", $this->payload(['current_weight' => 450]))->assertRedirect();
        $this->assertSame(2, $cow->weightRecords()->count());

        $this->actingAs($user)->post("/cows/{$cow->id}/weights", ['weight' => 470, 'date' => now()->toDateString()]);
        $this->assertSame('470.0', $cow->fresh()->current_weight);
    }

    public function test_health_record_crud_and_deworming_default_due_date(): void
    {
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->post("/cows/{$cow->id}/health", [
            'type' => 'deworming', 'title' => 'Ivermectin', 'date' => '2026-09-01',
        ])->assertRedirect();

        $record = $cow->healthRecords()->firstOrFail();
        $this->assertSame('2027-01-01', $record->next_due_date->toDateString());

        $this->actingAs($user)->delete("/cows/{$cow->id}/health/{$record->id}")->assertRedirect();
        $this->assertModelMissing($record);
    }

    public function test_pages_render_and_filters_work(): void
    {
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());
        Cow::create($this->payload(['name' => 'Bholu', 'gender' => 'male', 'breed' => 'Deshi']));

        foreach (['/cows', '/cows/create', "/cows/{$cow->id}", "/cows/{$cow->id}/edit"] as $url) {
            $this->actingAs($user)->get($url)->assertOk();
        }

        $this->actingAs($user)->get('/cows?breed=Deshi')->assertSee('Bholu')->assertDontSee('Lali');
    }

    public function test_cow_cannot_be_its_own_parent_and_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->put("/cows/{$cow->id}", $this->payload(['dam_id' => $cow->id]))->assertSessionHasErrors('dam_id');

        $this->actingAs($user)->delete("/cows/{$cow->id}")->assertRedirect('/cows');
        $this->assertModelMissing($cow);
    }

    public function test_birth_date_estimated_flag_is_saved_and_shown(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/cows', $this->payload(['birth_date_estimated' => 1]))->assertRedirect();
        $cow = Cow::firstOrFail();
        $this->assertTrue($cow->birth_date_estimated);

        $this->actingAs($user)->get("/cows/{$cow->id}")->assertSee('দাঁত দেখে আনুমানিক');

        $this->actingAs($user)->put("/cows/{$cow->id}", $this->payload())->assertRedirect();
        $this->assertFalse($cow->fresh()->birth_date_estimated);
    }

    public function test_teeth_chart_renders_on_the_form(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/cows/create')->assertOk()->assertSee('শুধু দুধের দাঁত')->assertSee('ক্ষয়ে যাওয়া দাঁত')
            ->assertSee(route('docs.cow-age'), false)
            ->assertSee('দাঁত দেখে কীভাবে বয়স নির্ধারণ করবেন');
    }

    public function test_docs_pages_render_and_require_login(): void
    {
        $this->get('/docs/cow-age')->assertRedirect('/login');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/docs')->assertOk();
        $this->actingAs($user)->get('/docs/cow-age')->assertOk()->assertSee('দাঁত দেখে গরুর বয়স বের করার নিয়ম')
            ->assertSee('এই সময় বকনা গরু হিটে')
            ->assertSee('এর মধ্যে প্রথম বিয়ান হয়ে থাকে')
            ->assertSee('এর মধ্যে দ্বিতীয় বিয়ান হয়ে থাকে')
            ->assertSee('দুধের দাঁত ও স্থায়ী দাঁত চেনার উপায়')
            ->assertSee('গরুর দাঁত সবসময়ই থাকে');
    }

    public function test_form_passes_stage_age_limits_to_the_browser(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/cows/create')->assertOk()->assertSee('min', false);
    }

    public function test_weight_doc_renders_and_is_linked_from_the_cow_form(): void
    {
        $this->get('/docs/cow-weight')->assertRedirect('/login');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/docs/cow-weight')->assertOk()
            ->assertSee('ফিতা দিয়ে গরুর ওজন বের করার নিয়ম')
            ->assertSee('৬৬০');
        $this->actingAs($user)->get('/cows/create')->assertSee(route('docs.cow-weight'), false);
    }

    public function test_create_form_hides_origin_and_parents_but_edit_form_shows_them(): void
    {
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->get('/cows/create')->assertOk()
            ->assertDontSee('name="purchase_price"', false)
            ->assertDontSee('name="dam_id"', false);

        $this->actingAs($user)->get("/cows/{$cow->id}/edit")->assertOk()
            ->assertSee('name="purchase_price"', false)
            ->assertSee('name="dam_id"', false);
    }

    public function test_store_without_origin_defaults_to_born(): void
    {
        $user = User::factory()->create();
        $data = $this->payload();
        unset($data['source']);

        $this->actingAs($user)->post('/cows', $data)->assertRedirect();

        $this->assertSame('born', Cow::firstOrFail()->source);
    }

    public function test_onboarding_saves_origin_and_parents(): void
    {
        $user = User::factory()->create();
        $dam = Cow::create($this->payload(['name' => 'Mother']));
        $sire = Cow::create($this->payload(['name' => 'Father', 'gender' => 'male']));
        $cow = Cow::create($this->payload(['name' => 'Calf']));

        $this->actingAs($user)->post("/cows/{$cow->id}/onboarding", [
            'source' => 'purchased',
            'purchase_date' => '2026-08-10',
            'purchase_price' => 85000,
            'dam_id' => $dam->id,
            'sire_id' => $sire->id,
            'dewormed' => 'no',
            'has_disease' => 'no',
        ])->assertRedirect("/cows/{$cow->id}");

        $cow->refresh();
        $this->assertSame('purchased', $cow->source);
        $this->assertSame('2026-08-10', $cow->purchase_date->toDateString());
        $this->assertSame('85000.00', $cow->purchase_price);
        $this->assertSame([$dam->id, $sire->id], [$cow->dam_id, $cow->sire_id]);

        $this->actingAs($user)->post("/cows/{$cow->id}/onboarding", [
            'source' => 'born', 'purchase_date' => '2026-08-10', 'purchase_price' => 1, 'dewormed' => 'no', 'has_disease' => 'no',
        ])->assertRedirect();

        $cow->refresh();
        $this->assertNull($cow->purchase_date);
        $this->assertNull($cow->purchase_price);
    }

    public function test_onboarding_rejects_wrong_gender_parent_and_self(): void
    {
        $user = User::factory()->create();
        $bull = Cow::create($this->payload(['name' => 'Bull', 'gender' => 'male']));
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->post("/cows/{$cow->id}/onboarding", [
            'source' => 'born', 'dam_id' => $bull->id, 'sire_id' => $cow->id, 'dewormed' => 'no', 'has_disease' => 'no',
        ])->assertSessionHasErrors(['dam_id', 'sire_id']);
    }

    public function test_wizard_modal_has_five_steps_with_parent_options(): void
    {
        $user = User::factory()->create();
        $dam = Cow::create($this->payload(['name' => 'Mother']));
        $cow = Cow::create($this->payload(['name' => 'Calf']));

        $this->actingAs($user)->withSession(['onboarding' => true])->get("/cows/{$cow->id}")
            ->assertOk()
            ->assertSee('/ 5', false)
            ->assertSee('name="source"', false)
            ->assertSee('Mother - ');
    }

    public function test_onboarding_with_no_disease_ignores_the_empty_hidden_rows(): void
    {
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->post("/cows/{$cow->id}/onboarding", [
            'source' => 'born', 'dewormed' => 'no', 'has_disease' => 'no',
            'diseases' => [['name' => '', 'date' => '', 'note' => '']],
        ])->assertSessionHasNoErrors()->assertRedirect("/cows/{$cow->id}");

        $this->assertSame(0, $cow->healthRecords()->count());
    }

    public function test_disease_validation_error_re_renders_the_wizard_without_crashing(): void
    {
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->followingRedirects()->from("/cows/{$cow->id}")->post("/cows/{$cow->id}/onboarding", [
            'source' => 'born', 'dewormed' => 'no', 'has_disease' => 'yes',
            'diseases' => [['name' => '', 'date' => '']],
        ])->assertOk()->assertSee('/ 5', false);
    }

    public function test_wizard_can_be_reopened_from_the_cow_page_and_edit_form_has_milk_fields(): void
    {
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->get("/cows/{$cow->id}")->assertOk()
            ->assertSee('open-onboarding', false)
            ->assertSee('name="dam_id"', false)
            ->assertSee('open: false', false);

        $this->actingAs($user)->get("/cows/{$cow->id}/edit")->assertSee('name="dam_milk_avg"', false)->assertSee('name="sire_milk_avg"', false);

        $this->actingAs($user)->put("/cows/{$cow->id}", $this->payload(['dam_milk_avg' => 12.5, 'sire_milk_avg' => 10]))->assertRedirect();
        $this->assertSame('12.5', $cow->fresh()->dam_milk_avg);
    }

    public function test_health_records_show_a_list_with_a_modal_form_and_reopen_on_error(): void
    {
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->get("/cows/{$cow->id}")->assertOk()
            ->assertSee('রেকর্ড যোগ করুন')
            ->assertSee('স্বাস্থ্য রেকর্ড যোগ করুন')
            ->assertSee('এখনও কোনো স্বাস্থ্য রেকর্ড নেই');

        $this->actingAs($user)->followingRedirects()->from("/cows/{$cow->id}")
            ->post("/cows/{$cow->id}/health", ['type' => 'vaccination', 'title' => '', 'date' => '2026-01-01'])
            ->assertOk()->assertSee('open: true', false);
    }

    public function test_dates_use_bengali_digits_in_bengali(): void
    {
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());
        $cow->healthRecords()->create(['type' => 'checkup', 'title' => 'Routine', 'date' => '2026-10-01']);

        $this->actingAs($user)->get("/cows/{$cow->id}")->assertOk()->assertSee('০১ অক্টো ২০২৬');
    }

    public function test_weight_history_is_a_list_with_a_modal_and_errors_reopen_only_that_modal(): void
    {
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->get("/cows/{$cow->id}")->assertOk()
            ->assertSee('ওজন যোগ করুন')
            ->assertSee('এখনও কোনো ওজনের রেকর্ড নেই');

        $page = $this->actingAs($user)->followingRedirects()->from("/cows/{$cow->id}")
            ->post("/cows/{$cow->id}/weights", ['weight' => 0, 'date' => '2026-01-01'])
            ->assertOk();

        $this->assertSame(1, substr_count($page->getContent(), 'open: true'));
        $this->assertDatabaseCount('weight_records', 0);
    }

    public function test_weight_list_shows_change_from_the_previous_record(): void
    {
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());
        $cow->weightRecords()->create(['weight' => 400, 'date' => '2026-09-01']);
        $cow->weightRecords()->create(['weight' => 412.5, 'date' => '2026-10-01']);

        $this->actingAs($user)->get("/cows/{$cow->id}")->assertOk()->assertSee('+১২.৫');
    }

    public function test_photo_can_be_uploaded_replaced_removed_and_is_deleted_with_the_cow(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/cows', $this->payload(['photo' => UploadedFile::fake()->image('a.jpg', 800, 600)]))->assertRedirect();
        $cow = Cow::firstOrFail();
        $first = $cow->photo;
        $this->assertNotNull($first);
        Storage::disk('public')->assertExists($first);

        $this->actingAs($user)->get("/cows/{$cow->id}")->assertOk()->assertSee('storage/'.$first, false);
        $this->actingAs($user)->get('/cows')->assertOk()->assertSee('storage/'.$first, false);

        $this->actingAs($user)->put("/cows/{$cow->id}", $this->payload(['photo' => UploadedFile::fake()->image('b.png')]))->assertRedirect();
        $second = $cow->fresh()->photo;
        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);

        $this->actingAs($user)->put("/cows/{$cow->id}", $this->payload())->assertRedirect();
        $this->assertSame($second, $cow->fresh()->photo);

        $this->actingAs($user)->put("/cows/{$cow->id}", $this->payload(['remove_photo' => 1]))->assertRedirect();
        $this->assertNull($cow->fresh()->photo);
        Storage::disk('public')->assertMissing($second);

        $this->actingAs($user)->put("/cows/{$cow->id}", $this->payload(['photo' => UploadedFile::fake()->image('c.jpg')]));
        $third = $cow->fresh()->photo;
        $this->actingAs($user)->delete("/cows/{$cow->id}")->assertRedirect('/cows');
        Storage::disk('public')->assertMissing($third);
    }

    public function test_photo_uses_the_configured_disk_and_failures_show_an_error(): void
    {
        Storage::fake('s3');
        config(['cows.photo_disk' => 's3']);
        $user = User::factory()->create();

        $this->actingAs($user)->post('/cows', $this->payload(['photo' => UploadedFile::fake()->image('a.jpg')]))->assertRedirect();
        $cow = Cow::firstOrFail();
        Storage::disk('s3')->assertExists($cow->photo);
        $this->assertNotNull($cow->photoUrl());

        Storage::shouldReceive('disk')->with('s3')->andThrow(new \RuntimeException('bucket missing'));
        $this->actingAs($user)->from('/cows/create')->post('/cows', $this->payload(['name' => 'Other', 'photo' => UploadedFile::fake()->image('b.jpg')]))
            ->assertSessionHasErrors('photo');
        $this->assertSame(1, Cow::count());
    }

    public function test_photo_must_be_a_small_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/cows', $this->payload(['photo' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf')]))->assertSessionHasErrors('photo');
        $this->actingAs($user)->post('/cows', $this->payload(['photo' => UploadedFile::fake()->image('big.jpg')->size(5000)]))->assertSessionHasErrors('photo');
        $this->assertDatabaseCount('cows', 0);
    }

    public function test_cow_form_can_upload_files(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/cows/create')->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="photo"', false);
    }

    public function test_photo_can_be_added_changed_and_removed_straight_from_the_cow_page(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->get("/cows/{$cow->id}")->assertOk()
            ->assertSee('ছবি যোগ করুন')
            ->assertSee('name="photo"', false)
            ->assertDontSee('ছবি সরান');

        $this->actingAs($user)->post("/cows/{$cow->id}/photo", ['photo' => UploadedFile::fake()->image('a.jpg')])->assertRedirect();
        $first = $cow->fresh()->photo;
        Storage::disk('public')->assertExists($first);

        $this->actingAs($user)->get("/cows/{$cow->id}")->assertSee('ছবি বদলান')->assertSee('ছবি সরান');

        $this->actingAs($user)->post("/cows/{$cow->id}/photo", ['photo' => UploadedFile::fake()->image('b.png')])->assertRedirect();
        Storage::disk('public')->assertMissing($first);
        $second = $cow->fresh()->photo;

        $this->actingAs($user)->delete("/cows/{$cow->id}/photo")->assertRedirect();
        $this->assertNull($cow->fresh()->photo);
        Storage::disk('public')->assertMissing($second);
    }

    public function test_photo_endpoint_rejects_non_images(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->post("/cows/{$cow->id}/photo", ['photo' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')])->assertSessionHasErrors('photo');
        $this->actingAs($user)->post("/cows/{$cow->id}/photo", [])->assertSessionHasErrors('photo');
        $this->assertNull($cow->fresh()->photo);
    }

    public function test_liver_zinc_doc_renders_and_is_linked(): void
    {
        $this->get('/docs/cow-liver-zinc')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())->get('/docs/cow-liver-zinc')->assertOk()
            ->assertSee('গবাদিপশুর লিভার টনিক ও জিংক')
            ->assertSee('প্রতিদিন কতটুকু জিংক')
            ->assertSee('ঘরে তৈরি করা লিভার টনিক')
            ->assertSee('বেশি জিংক ক্ষতিকর')
            ->assertSee('সাবধান: আগে কৃমিনাশক')
            ->assertSee('Hepatolin')
            ->assertSee('Xinc Care');

        $this->actingAs(User::factory()->create())->get('/docs')->assertSee(route('docs.cow-liver-zinc'), false);
    }

    public function test_cow_page_suggests_next_deworming_by_age_and_history(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 22)->startOfDay());
        $user = User::factory()->create();

        $calf = Cow::create($this->payload(['name' => 'Chhoto', 'birth_date' => '2026-10-02', 'current_weight' => 50]));
        $this->actingAs($user)->get("/cows/{$calf->id}")->assertOk()
            ->assertSee('কৃমিনাশকের পরামর্শ')
            ->assertSee('Peravet Powder')
            ->assertSee('#calf-plan', false);

        $calf->healthRecords()->create(['type' => 'deworming', 'title' => 'Peravet Powder', 'date' => '2026-10-05']);
        $this->actingAs($user)->get("/cows/{$calf->id}")->assertSee('Neotrax Vet');

        $adult = Cow::create($this->payload(['name' => 'Boro', 'birth_date' => '2022-01-01', 'current_weight' => 300]));
        $this->actingAs($user)->get("/cows/{$adult->id}")->assertSee('Trilev-Vet')->assertSee('#adult-plan', false);

        $adult->healthRecords()->create(['type' => 'deworming', 'title' => 'Trilev-Vet', 'date' => '2026-06-01']);
        $this->actingAs($user)->get("/cows/{$adult->id}")->assertSee('Peraclear')->assertSee('৯.১');
    }

    public function test_vaccination_doc_renders_and_is_linked(): void
    {
        $this->get('/docs/cow-vaccination')->assertRedirect('/login');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/docs/cow-vaccination')->assertOk()
            ->assertSee('গবাদিপশুর টিকা')
            ->assertSee('ক্ষুরারোগ (FMD)')
            ->assertSee('বাছুরের টিকার ধারা')
            ->assertSee('শুধু সুস্থ পশুকে টিকা দিন');
        $this->actingAs($user)->get('/docs')->assertSee(route('docs.cow-vaccination'), false);
    }

    public function test_cow_page_suggests_fmd_and_lsd_and_checks_vaccine_records(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 22)->startOfDay());
        $user = User::factory()->create();
        $cow = Cow::create($this->payload(['name' => 'Boro', 'birth_date' => '2022-01-01']));

        $this->actingAs($user)->get("/cows/{$cow->id}")->assertOk()
            ->assertSee('টিকার পরামর্শ')
            ->assertSee('ক্ষুরারোগ')
            ->assertSee('এখনই দিন')
            ->assertSee(route('docs.cow-vaccination'), false);

        $cow->healthRecords()->create(['type' => 'vaccination', 'title' => 'FMD KhuraVax', 'date' => '2026-11-10']);
        $page = $this->actingAs($user)->get("/cows/{$cow->id}");
        $page->assertSee('১ মাসের ফাঁক')->assertSee('FMD KhuraVax');

        $cow->healthRecords()->delete();
        $cow->healthRecords()->create(['type' => 'vaccination', 'title' => 'FMD', 'date' => '2026-01-10']);
        $this->actingAs($user)->get("/cows/{$cow->id}")->assertSee('দেরি');

        $calf = Cow::create($this->payload(['name' => 'Chhoto', 'birth_date' => '2026-10-02']));
        $this->actingAs($user)->get("/cows/{$calf->id}")->assertSee('প্রথম ডোজ ৩ মাস বয়স থেকে')->assertDontSee('প্রথম ডোজ ৪ মাস বয়স থেকে');
    }

    public function test_vaccine_reminder_turns_amber_two_months_before_due(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 22)->startOfDay());
        $cow = Cow::create($this->payload(['birth_date' => '2022-01-01']));
        $cow->healthRecords()->create(['type' => 'vaccination', 'title' => 'FMD', 'date' => '2026-11-22']);
        $cow->healthRecords()->create(['type' => 'vaccination', 'title' => 'LSD', 'date' => '2026-11-22']);

        $advice = app(\App\Services\VaccinationAdvisor::class)->advise($cow->fresh('healthRecords'));
        $this->assertSame('upcoming', collect($advice['items'])->firstWhere('key', 'fmd')['status']);
        $this->assertSame([], $advice['actionable']);
        $this->actingAs(User::factory()->create())->get("/cows/{$cow->id}")->assertDontSee('টিকার পরামর্শ');

        $this->travelTo(now()->setDate(2027, 1, 22)->startOfDay());
        $advice = app(\App\Services\VaccinationAdvisor::class)->advise($cow->fresh('healthRecords'));
        $this->assertSame('soon', collect($advice['items'])->firstWhere('key', 'fmd')['status']);
        $this->assertCount(1, $advice['actionable']);
        $this->actingAs(User::factory()->create())->get("/cows/{$cow->id}")->assertSee('টিকার পরামর্শ');
    }

    public function test_vaccine_record_needs_a_disease_and_any_name_is_recognised(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 22)->startOfDay());
        $user = User::factory()->create();
        $cow = Cow::create($this->payload(['birth_date' => '2022-01-01']));

        $this->actingAs($user)->post("/cows/{$cow->id}/health", ['type' => 'vaccination', 'title' => 'ABC', 'date' => '2026-11-01'])
            ->assertSessionHasErrors('vaccine_for');

        $this->actingAs($user)->post("/cows/{$cow->id}/health", ['type' => 'vaccination', 'title' => 'ABC', 'vaccine_for' => 'lsd', 'date' => '2026-11-01'])
            ->assertSessionHasNoErrors();

        $this->actingAs($user)->post("/cows/{$cow->id}/health", ['type' => 'deworming', 'title' => 'X', 'vaccine_for' => 'lsd', 'date' => '2026-11-02']);
        $this->assertNull($cow->healthRecords()->where('type', 'deworming')->first()->vaccine_for);

        $advice = app(\App\Services\VaccinationAdvisor::class)->advise($cow->fresh('healthRecords'));
        $lsd = collect($advice['items'])->firstWhere('key', 'lsd');
        $this->assertSame('ABC', $lsd['last']->title);
        $this->assertSame('upcoming', $lsd['status']);
    }

    public function test_treatment_docs_list_fmd_and_open_its_page(): void
    {
        $this->get('/docs/treatment')->assertRedirect('/login');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/docs')->assertSee(route('docs.treatment'), false);
        $this->actingAs($user)->get('/docs/treatment')->assertOk()
            ->assertSee('ক্ষুরারোগ (FMD)')
            ->assertSee(route('docs.treatment-fmd'), false)
            ->assertSee(route('docs.cow-deworming'), false)
            ->assertSee(route('docs.treatment-fever'), false);
        $this->actingAs($user)->get('/docs/treatment/bloat')->assertOk()
            ->assertSee('গবাদিপশুর গ্যাস ও পেট ফাঁপা: দ্রুত ব্যবস্থা নিন');
        $this->actingAs($user)->get('/docs/treatment/diarrhea')->assertOk()
            ->assertSee('গবাদিপশুর পাতলা পায়খানা: কী করবেন')
            ->assertSee('Amodis-Vet');
        $this->actingAs($user)->get('/docs/treatment/cold')->assertOk()
            ->assertSee('গবাদিপশুর সর্দি-ঠান্ডা: লক্ষণ ও চিকিৎসা')
            ->assertSee('Antihista-Vet');
        $this->actingAs($user)->get('/docs/treatment/fever')->assertOk()
            ->assertSee('গবাদিপশুর জ্বর: কী করবেন')
            ->assertSee('তাপমাত্রা দেখুন')
            ->assertSee('এখনই ডাক্তারকে ডাকুন'.'', false);
        $this->actingAs($user)->get('/docs/treatment/fmd')->assertOk()
            ->assertSee('ক্ষুরারোগ (FMD): চিকিৎসা ও যত্ন')
            ->assertSee('ক্ষুরারোগের ভাইরাসের কোনো ওষুধ নেই')
            ->assertSee('মুখের ঘা')
            ->assertSee('পায়ের ঘা')
            ->assertSee('Nebanol')
            ->assertSee('Riboson')
            ->assertSee('images/docs/apthocare.jpg', false)
            ->assertSee(route('docs.cow-vaccination').'#vaccine-fmd', false)
            ->assertSee(route('docs.farm-flies'), false)
            ->assertSee('images/docs/protex-g.jpg', false)
            ->assertSee('images/docs/fmd/drooling.jpg', false);
    }

    public function test_cow_care_doc_renders_and_is_linked(): void
    {
        $this->get('/docs/cow-care')->assertRedirect('/login');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/docs')->assertSee(route('docs.cow-care'), false);
        $this->actingAs($user)->get('/docs/cow-care')->assertOk()
            ->assertSee('গাভী ও গর্ভবতী গাভীর পরিচর্যা')
            ->assertSee('X-Zelit')
            ->assertSee('images/docs/care/x-zelit.jpg', false);
    }

    public function test_dry_period_and_feed_docs_render_and_are_linked(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/docs/cow-care')->assertOk()
            ->assertSee(route('docs.cow-dry-period'), false)
            ->assertSee(route('docs.cow-feed'), false)
            ->assertSee('গর্ভাবস্থায় টিকা');
        $this->actingAs($user)->get('/docs/cow-dry-period')->assertOk()
            ->assertSee('শুকানোর সময়: কী এবং কীভাবে করবেন');
        $this->actingAs($user)->get('/docs/cow-feed')->assertOk()
            ->assertSee('গবাদিপশুর নিয়মিত খাবার: কী দেবেন ও কতটুকু')
            ->assertSee('আপনার গরুর দৈনিক খাবারের পরিকল্পনা');
    }

    public function test_concentrate_doc_renders_and_is_linked(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/docs')->assertSee(route('docs.cow-concentrate'), false);
        $this->actingAs($user)->get('/docs/cow-feed')->assertSee(route('docs.cow-concentrate'), false);
        $this->actingAs($user)->get('/docs/cow-concentrate')->assertOk()
            ->assertSee('ষাঁড় বা বলদ (মোটাতাজাকরণ)')
            ->assertSee('সরিষার খৈল');
    }

    public function test_farm_flies_doc_renders_and_is_linked(): void
    {
        $this->get('/docs/farm-flies')->assertRedirect('/login');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/docs')->assertSee(route('docs.farm-flies'), false);
        $this->actingAs($user)->get('/docs/farm-flies')->assertOk()
            ->assertSee('খামারের মশা-মাছি কীভাবে তাড়াবেন')
            ->assertSee('Ectonil-Vet')
            ->assertSee('তার্পিন তেল')
            ->assertSee('ওলানে কখনো দেবেন না')
            ->assertSee('images/docs/ectonil-vet.jpg', false);
    }

    public function test_deworming_doc_renders_and_is_linked(): void
    {
        $this->get('/docs/cow-deworming')->assertRedirect('/login');

        $user = User::factory()->create();
        $cow = Cow::create($this->payload());

        $this->actingAs($user)->get('/docs/cow-deworming')->assertOk()
            ->assertSee('গরুর কৃমি ও তার প্রতিকার')
            ->assertSee('কৃমিনাশকের ২ দিন পর: লিভার টনিক ও জিংক')
            ->assertSee(route('docs.cow-liver-zinc'), false)
            ->assertSee('সব গবাদিপশুর জন্য গুরুত্বপূর্ণ: অসুস্থ অবস্থায় কৃমিনাশক নয়')
            ->assertSee('জ্বর বা ডায়রিয়া থাকলে গরু বা বাছুরকে কৃমিনাশক দেবেন না')
            ->assertSee('প্রতিটি ডোজের আগে নিশ্চিত করুন পশু যথেষ্ট সুস্থ')
            ->assertSee('গরুর স্বাভাবিক তাপমাত্রা প্রায় ৩৮ থেকে ৩৯.৩')
            ->assertSee('এর যেকোনো একটি ঠিক না থাকলে বা নিশ্চিত না হলে কৃমিনাশক দেবেন না।')
            ->assertSee('Albendazole')
            ->assertSee('images/docs/albendazole.jpg', false)
            ->assertSee('images/docs/ivermectin.jpg', false)
            ->assertSee('ওষুধের ছবি দেখুন')
            ->assertSee('বকনা বাছুরের কৃমিনাশক পরিকল্পনা')
            ->assertSee('টেট্রামিসোল একই ওষুধের মিশ্র রূপ')
            ->assertSee('বাংলাদেশের লেবেল (লেভানিড ভেট): গর্ভাবস্থার প্রথম ৩ মাসে দেবেন না')
            ->assertSee('কৃমিনাশক কীভাবে দেবেন: খালি পেটে')
            ->assertSee('ওষুধ দেওয়ার পর ১ ঘণ্টা অন্য কোনো খাবার দেওয়ার দরকার নেই')
            ->assertSee('চিনি বা চিটাগুড়')
            ->assertSee('বড় গরুর কৃমিনাশক পরিকল্পনা')
            ->assertSee('Leva Vet')
            ->assertSee('কৃমিনাশক দেওয়ার পর খাবারে রুচি কমলে')
            ->assertSee('Digestive P')
            ->assertSee('Biogut Vet')
            ->assertSee('Levanid Vet')
            ->assertSee('খামারের অভিজ্ঞতা: পাতলা পায়খানা হতে পারে')
            ->assertSee('Trilev-Vet')
            ->assertSee('এই পরিকল্পনায় নেই, এবং কেন')
            ->assertDontSee('ট্রাইলেভ-ভেট ও এলটি-ভেট: ওজন অনুযায়ী বোলাস')
            ->assertSee('Double Dex Vet')
            ->assertSee('A-Mectin Plus Vet')
            ->assertSee('Vermic Plus')
            ->assertSee('প্রজনন ক্ষমতার উপর প্রভাব নেই')
            ->assertSee('৭৫ কেজিতে ১টি বোলাস')
            ->assertSee('Renadex Vet')
            ->assertSee('৪১ থেকে ৭৫ কেজি: ১টি ট্যাবলেট')
            ->assertSee('LT-Vet')
            ->assertSee('গর্ভাবস্থার প্রথম ৩ মাস ও শেষ ৩ মাসে না দেওয়াই ভালো')
            ->assertSee('Peraclear')
            ->assertSee('শুধু গর্ভাবস্থায় নিরাপদ ওষুধ আছে')
            ->assertSee('Tremacid')
            ->assertSee('চোখের কৃমি (থেলাজিয়া)')
            ->assertSee('শুধু চোখ দিয়ে পানি পড়া সাধারণত পেটের কৃমির লক্ষণ নয়')
            ->assertSee('মাস অনুযায়ী টেবিল')
            ->assertSee('১ কেজিতে ০.৮ মিলি')
            ->assertSee('এরপর বড় গরুর পরিকল্পনা মানুন')
            ->assertSee('৪র্থ মাসের পর নিচের বড় গরুর পরিকল্পনা মানুন')
            ->assertSee('Peravet Powder')
            ->assertSee('Neotrax Vet')
            ->assertSee('Benazol Vet 600 mg')
            ->assertSee('Peraclear 250 mg')
            ->assertSee('Vermic 10 mg/ml')
            ->assertSee('গর্ভবতী গাভী ও প্রজননের জন্য রাখা গাভী')
            ->assertSee('প্রজননের (কৃত্রিম প্রজনন বা ষাঁড়) পর প্রথম ৪৫ দিনে')
            ->assertSee(route('docs.cow-weight'), false);
        $this->actingAs($user)->get('/docs')->assertSee(route('docs.cow-deworming'), false);
        $this->actingAs($user)->get("/cows/{$cow->id}")->assertSee(route('docs.cow-deworming'), false);
    }

    public function test_deworming_doc_picker_modal_lists_cows_and_has_plan_anchors(): void
    {
        $user = User::factory()->create();
        $calf = Cow::create($this->payload(['name' => 'Chhoto', 'birth_date' => now()->subMonths(2)->toDateString()]));
        Cow::create($this->payload(['name' => 'Boro', 'birth_date' => now()->subYears(4)->toDateString()]));
        Cow::create($this->payload(['name' => 'Sold one', 'status' => 'sold']));

        $page = $this->actingAs($user)->get('/docs/cow-deworming')->assertOk()
            ->assertSee('এটি কোন পশুর জন্য?')
            ->assertSee('যেকোনো একটি করুন')
            ->assertSee('শুধু বয়স লিখলেই চলবে')
            ->assertSee('আমার গরু বেছে নিন')
            ->assertSee('id="calf-plan"', false)
            ->assertSee('id="adult-plan"', false)
            ->assertSee('Chhoto')
            ->assertSee('Boro')
            ->assertDontSee('Sold one');

        $html = $page->getContent();

        preg_match('/id="calf-plan".*?<h2[^>]*>(.*?)<\/h2>/s', $html, $calfHeading);
        preg_match('/id="adult-plan".*?<h2[^>]*>(.*?)<\/h2>/s', $html, $adultHeading);
        $this->assertStringContainsString('বকনা বাছুরের কৃমিনাশক পরিকল্পনা', $calfHeading[1]);
        $this->assertStringContainsString('বড় গরুর কৃমিনাশক পরিকল্পনা', $adultHeading[1]);

        $this->assertStringContainsString('\\u0022months\\u0022:2', $page->getContent());
        $this->assertStringContainsString($calf->displayNumber(), $page->getContent());
    }
}
