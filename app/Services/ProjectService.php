<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProjectService
{
    /**
    * @param array<string, mixed> $data
    */
    public function create(array $data): Project
    {
        return DB::transaction(function () use ($data) {
            $payload = $this->prepare($data);
            return Project::create($payload);
        });
    }

    /**
    * @param Project $project
    * @param array<string, mixed> $data
    */
    public function update(Project $project, array $data): Project
    {
        return DB::transaction(function () use ($project, $data) {
            $payload = $this->prepare($data, $project->id);
            $project->update($payload);
            return $project;
        });
    }

    public function delete(Project $project): void
    {
        $project->delete();
    }

    /**
    * Normalize payload, generate slug, cast booleans.
    * @param array<string, mixed> $data
    * @param int|null $ignoreId
    * @return array<string, mixed>
    */
    protected function prepare(array $data, ?int $ignoreId = null): array
    {
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? $data['title'], $ignoreId);
        $data['is_published'] = isset($data['is_published']) ? (bool)$data['is_published'] : false;
        return $data;
    }

    protected function uniqueSlug(string $base, ?int $ignoreId = null): string
    {
        $slug = Str::slug($base);
        $original = $slug;
        $i = 1;
        while (
            Project::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $original . '-' . $i;
            $i++;
        }
        return $slug;
    }
}

