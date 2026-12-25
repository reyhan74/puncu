<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table         = 'posts';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'category_id', 'slug', 'title', 'excerpt', 'content', 'image', 'status', 'published_at', 'views',
    ];
    protected $useTimestamps = true;

    /**
     * Query dasar berita yang sudah terbit.
     */
    protected function publishedBuilder()
    {
        return $this->db->table('posts p')
            ->select('p.*, c.nama AS category_name, c.slug AS category_slug, c.warna AS category_color')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('p.status', 'published')
            ->groupStart()
                ->where('p.published_at <=', date('Y-m-d H:i:s'))
                ->orWhere('p.published_at', null)
            ->groupEnd();
    }

    /**
     * @return array{items: list<array<string, mixed>>, pagination: array{page: int, perPage: int, total: int, totalPages: int}}
     */
    public function getPublished(int $perPage = 6, ?string $categorySlug = null, string $search = ''): array
    {
        $builder = $this->publishedBuilder();

        if ($categorySlug !== null && $categorySlug !== '') {
            $builder->where('c.slug', $categorySlug);
        }
        if ($search !== '') {
            $builder->groupStart()
                ->like('p.title', $search)
                ->orLike('p.excerpt', $search)
                ->orLike('p.content', $search)
                ->groupEnd();
        }

        $items = $builder->orderBy('p.published_at', 'DESC')->orderBy('p.id', 'DESC')->get()->getResultArray();

        $total      = count($items);
        $perPage    = max(1, $perPage);
        $totalPages = (int) max(1, ceil($total / $perPage));
        $page       = min($totalPages, max(1, (int) (service('request')->getGet('page') ?? 1)));
        $offset     = ($page - 1) * $perPage;
        $slice      = array_slice($items, $offset, $perPage);

        return [
            'items'      => $slice,
            'pagination' => [
                'page'       => $page,
                'perPage'    => $perPage,
                'total'      => $total,
                'totalPages' => $totalPages,
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getLatest(int $limit = 3): array
    {
        return $this->publishedBuilder()
            ->orderBy('p.published_at', 'DESC')
            ->orderBy('p.id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function findBySlug(string $slug): ?array
    {
        $row = $this->publishedBuilder()->where('p.slug', $slug)->get()->getRowArray();

        return $row ?: null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getRelated(int $excludeId, ?int $categoryId, int $limit = 3): array
    {
        $builder = $this->publishedBuilder()->where('p.id !=', $excludeId);
        if ($categoryId !== null) {
            $builder->where('p.category_id', $categoryId);
        }
        $rows = $builder->orderBy('p.published_at', 'DESC')->limit($limit)->get()->getResultArray();

        if (count($rows) < $limit) {
            $more = $this->publishedBuilder()
                ->where('p.id !=', $excludeId)
                ->orderBy('p.published_at', 'DESC')
                ->limit($limit * 2)
                ->get()
                ->getResultArray();
            $seen = array_column($rows, 'id');
            foreach ($more as $row) {
                if (count($rows) >= $limit) {
                    break;
                }
                if (! in_array($row['id'], $seen, true)) {
                    $rows[] = $row;
                    $seen[] = $row['id'];
                }
            }
        }

        return $rows;
    }

    public function getAdminList(): array
    {
        return $this->db->table('posts p')
            ->select('p.*, c.nama AS category_name')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->orderBy('p.published_at', 'DESC')
            ->orderBy('p.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function incrementViews(int $id): void
    {
        $this->db->table('posts')->where('id', $id)->set('views', 'views + 1', false)->update();
    }
}
