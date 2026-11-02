<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProjectControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_page_displays_project_form(): void
    {
        $response = $this->get(route('admin.projects.create'));

        $response->assertOk();
        $response->assertSee('name="title"', false);
        $response->assertSee('name="description"', false);
        $response->assertSee('name="image"', false);
        $response->assertSee('id="image-preview-container"', false);
        $response->assertSee('id="image-preview"', false);
    }

    public function test_project_list_keeps_new_projects_after_existing_projects(): void
    {
        Project::create([
            'title' => 'Project Lama',
            'description' => 'Deskripsi project lama.',
            'teknologi' => 'Laravel',
            'status' => 'selesai',
        ]);
        Project::create([
            'title' => 'Project Baru',
            'description' => 'Deskripsi project baru.',
            'teknologi' => 'Laravel',
            'status' => 'selesai',
        ]);

        $response = $this->get(route('admin.projects.index'));

        $response->assertSeeInOrder(['Project Lama', 'Project Baru']);
    }

    public function test_valid_project_submission_creates_project_and_stores_image(): void
    {
        Storage::fake('project-images');

        $response = $this->post(route('admin.projects.store'), [
            'title' => 'Website Perpustakaan',
            'description' => 'Sistem katalog dan peminjaman buku.',
            'teknologi' => 'Laravel',
            'image' => UploadedFile::fake()->image('perpustakaan.jpg'),
            'status' => 'selesai',
        ]);

        $response->assertRedirect(route('admin.projects.index'));
        $response->assertSessionHas('success', 'Project berhasil ditambahkan.');
        $this->assertDatabaseHas('projects', [
            'title' => 'Website Perpustakaan',
            'description' => 'Sistem katalog dan peminjaman buku.',
            'teknologi' => 'Laravel',
            'status' => 'selesai',
        ]);

        $project = Project::where('title', 'Website Perpustakaan')->firstOrFail();
        Storage::disk('project-images')->assertExists($project->image);
    }

    public function test_invalid_project_submission_returns_validation_errors(): void
    {
        $response = $this->post(route('admin.projects.store'), []);

        $response->assertSessionHasErrors(['title', 'description', 'teknologi', 'status']);
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_edit_page_displays_existing_project_values(): void
    {
        $project = Project::create([
            'title' => 'Website Perpustakaan',
            'description' => 'Sistem katalog buku.',
            'teknologi' => 'Laravel',
            'image' => 'project1.jpg',
            'status' => 'selesai',
        ]);

        $response = $this->get(route('admin.projects.edit', $project));

        $response->assertOk();
        $response->assertSee('Website Perpustakaan');
        $response->assertSee('Sistem katalog buku.');
        $response->assertSee('name="_method" value="PUT"', false);
    }

    public function test_valid_project_update_changes_existing_record(): void
    {
        $project = Project::create([
            'title' => 'Website Perpustakaan',
            'description' => 'Sistem katalog buku.',
            'teknologi' => 'Laravel',
            'image' => 'project1.jpg',
            'status' => 'selesai',
        ]);

        $response = $this->put(route('admin.projects.update', $project), [
            'title' => 'Website Perpustakaan Digital',
            'description' => 'Katalog dan peminjaman buku daring.',
            'teknologi' => 'Laravel dan MySQL',
            'status' => 'Dalam Proses',
        ]);

        $response->assertRedirect(route('admin.projects.index'));
        $response->assertSessionHas('success', 'Project berhasil diperbarui.');
        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'title' => 'Website Perpustakaan Digital',
            'description' => 'Katalog dan peminjaman buku daring.',
            'teknologi' => 'Laravel dan MySQL',
            'image' => 'project1.jpg',
            'status' => 'Dalam Proses',
        ]);
    }

    public function test_project_update_replaces_uploaded_image(): void
    {
        Storage::fake('project-images');
        Storage::disk('project-images')->put('projects/old-image.jpg', 'old image');
        $project = Project::create([
            'title' => 'Website Perpustakaan',
            'description' => 'Sistem katalog buku.',
            'teknologi' => 'Laravel',
            'image' => 'projects/old-image.jpg',
            'status' => 'selesai',
        ]);

        $response = $this->put(route('admin.projects.update', $project), [
            'title' => 'Website Perpustakaan',
            'description' => 'Sistem katalog buku.',
            'teknologi' => 'Laravel',
            'image' => UploadedFile::fake()->image('perpustakaan-baru.jpg'),
            'status' => 'selesai',
        ]);

        $response->assertRedirect(route('admin.projects.index'));
        $project->refresh();
        Storage::disk('project-images')->assertExists($project->image);
        Storage::disk('project-images')->assertMissing('projects/old-image.jpg');
    }
}
