<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\ActivityLog;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Icon;
use App\Models\Destination;
use App\Models\Package;

/**
 * One controller for every catalogue resource. What each one looks like is
 * declared in app/Admin/resources.php rather than written out six times.
 */
final class ResourceController extends AdminController
{
    private const PER_PAGE = 20;

    /** @var array<string, mixed> */
    private array $spec = [];
    private string $key = '';
    /** @var class-string<\App\Models\Model> */
    private string $model = '';

    /* ------------------------------------------------------------- list */

    public function index(array $args): void
    {
        $this->boot($args);

        $search  = str_input('q');
        $page    = $this->page();
        $perPage = self::PER_PAGE;

        [$where, $bindings] = $this->listWhere($search);
        $clause = $where === [] ? '' : ' WHERE ' . implode(' AND ', $where);
        $table  = $this->table();

        $total  = (int) Database::scalar('SELECT COUNT(*) FROM ' . $table . $clause, $bindings);
        $pages  = (int) max(1, ceil($total / $perPage));
        $offset = (min($page, $pages) - 1) * $perPage;
        $order  = (string) ($this->spec['order'] ?? 'id DESC');

        $rows = Database::select(
            'SELECT * FROM ' . $table . $clause . ' ORDER BY ' . $order . " LIMIT {$perPage} OFFSET {$offset}",
            $bindings
        );

        $this->render('admin/resource-index', [
            'title'    => (string) $this->spec['label'],
            'spec'     => $this->spec,
            'resource' => $this->key,
            'rows'     => $rows,
            'total'    => $total,
            'page'     => min($page, $pages),
            'pages'    => $pages,
            'search'   => $search,
            'query'    => $this->query(),
            'options'  => $this->optionSets(),
        ]);
    }

    /* ------------------------------------------------------------- form */

    public function create(array $args): void
    {
        $this->boot($args);

        $this->render('admin/resource-form', [
            'title'    => 'New ' . strtolower((string) $this->spec['singular']),
            'spec'     => $this->spec,
            'resource' => $this->key,
            'record'   => $this->blank(),
            'isNew'    => true,
            'options'  => $this->optionSets(),
        ]);
    }

    public function edit(array $args): void
    {
        $this->boot($args);
        $record = $this->find((int) ($args['id'] ?? 0));

        $this->render('admin/resource-form', [
            'title'    => 'Edit ' . strtolower((string) $this->spec['singular']),
            'spec'     => $this->spec,
            'resource' => $this->key,
            'record'   => $record,
            'isNew'    => false,
            'options'  => $this->optionSets(),
        ]);
    }

    /* ------------------------------------------------------------ write */

    public function store(array $args): void
    {
        $this->boot($args);
        Csrf::verify();

        $data = $this->collect();
        $error = $this->validate($data, null);
        if ($error !== null) {
            $this->back('/admin/' . $this->key . '/create', $error, 'error');
        }

        $id = ($this->model)::create($data);
        ActivityLog::record($this->key . '.created', $this->key, $id, (string) $this->titleOf($data));

        $this->back('/admin/' . $this->key . '/' . $id . '/edit', ucfirst((string) $this->spec['singular']) . ' created.');
    }

    public function update(array $args): void
    {
        $this->boot($args);
        Csrf::verify();

        $id     = (int) ($args['id'] ?? 0);
        $record = $this->find($id);

        $data  = $this->collect();
        $error = $this->validate($data, $id);
        if ($error !== null) {
            $this->back('/admin/' . $this->key . '/' . $id . '/edit', $error, 'error');
        }

        ($this->model)::update($id, $data);
        ActivityLog::record($this->key . '.updated', $this->key, $id, (string) $this->titleOf($data + $record));

        $this->back('/admin/' . $this->key . '/' . $id . '/edit', 'Saved.');
    }

    public function destroy(array $args): void
    {
        $this->boot($args);
        Csrf::verify();

        $id     = (int) ($args['id'] ?? 0);
        $record = $this->find($id);

        ($this->model)::delete($id);
        ActivityLog::record($this->key . '.deleted', $this->key, $id, (string) $this->titleOf($record));

        $this->back('/admin/' . $this->key, ucfirst((string) $this->spec['singular']) . ' deleted.');
    }

    /** Copy a record as a draft — faster than retyping a similar package. */
    public function duplicate(array $args): void
    {
        $this->boot($args);
        Csrf::verify();

        $record = $this->find((int) ($args['id'] ?? 0));
        unset($record['id'], $record['created_at'], $record['updated_at']);

        $record['status'] = 'draft';
        $record['views']  = 0;

        foreach (['name', 'title'] as $field) {
            if (isset($record[$field])) {
                $record[$field] = $record[$field] . ' (copy)';
            }
        }
        if (isset($record['slug'])) {
            $record['slug'] = ($this->model)::uniqueSlug(slugify((string) $record['slug'] . '-copy'));
        }

        $id = ($this->model)::create($record);
        ActivityLog::record($this->key . '.duplicated', $this->key, $id, (string) $this->titleOf($record));

        $this->back('/admin/' . $this->key . '/' . $id . '/edit', 'Duplicated as a draft. Nothing is live until you publish it.');
    }

    /** Flip a boolean column (featured, trending) straight from the list. */
    public function toggle(array $args): void
    {
        $this->boot($args);
        Csrf::verify();

        $id     = (int) ($args['id'] ?? 0);
        $record = $this->find($id);
        $column = str_input('column');

        if (!in_array($column, ['featured', 'trending', 'status'], true) || !array_key_exists($column, $record)) {
            $this->back('/admin/' . $this->key, 'That cannot be toggled.', 'error');
        }

        if ($column === 'status') {
            $live  = in_array($record['status'], ['published', 'approved', 'active'], true);
            $value = $live ? $this->offStatus() : $this->onStatus();
        } else {
            $value = empty($record[$column]) ? 1 : 0;
        }

        ($this->model)::update($id, [$column => $value]);
        ActivityLog::record($this->key . '.toggled', $this->key, $id, $column . ' = ' . $value);

        $this->back('/admin/' . $this->key . '?' . http_build_query($this->query([])), 'Updated.');
    }

    /* --------------------------------------------------------- internals */

    private function boot(array $args): void
    {
        $resources = require MP_APP . '/Admin/resources.php';
        $key = (string) ($args['resource'] ?? '');

        if (!isset($resources[$key])) {
            http_response_code(404);
            echo \App\Core\View::render('admin/403', [
                'title'      => 'Not found',
                'permission' => $key !== '' ? $key : 'unknown section',
            ], 'layouts/admin');
            exit;
        }

        $this->key   = $key;
        $this->spec  = $resources[$key];
        $this->model = $this->spec['model'];

        $this->require((string) $this->spec['permission']);
    }

    private function table(): string
    {
        return Database::quote(($this->model)::table());
    }

    private function find(int $id): array
    {
        $record = ($this->model)::find($id);
        if (!$record) {
            $this->back('/admin/' . $this->key, 'That record no longer exists.', 'error');
        }
        return $record;
    }

    /** @return array{0: array<int, string>, 1: array<int, mixed>} */
    private function listWhere(string $search): array
    {
        $where = [];
        $bindings = [];

        foreach ((array) ($this->spec['filters'] ?? []) as $column => $filter) {
            $value = str_input((string) $column);
            if ($value !== '' && $value !== 'all') {
                $where[] = Database::quote((string) $column) . ' = ?';
                $bindings[] = $value;
            }
        }

        if ($search !== '') {
            $parts = [];
            foreach ((array) ($this->spec['search'] ?? []) as $column) {
                $parts[] = 'LOWER(' . Database::quote((string) $column) . ') LIKE LOWER(?)';
                $bindings[] = '%' . $search . '%';
            }
            if ($parts !== []) {
                $where[] = '(' . implode(' OR ', $parts) . ')';
            }
        }

        return [$where, $bindings];
    }

    /** An empty record with sensible defaults, for the create form. */
    private function blank(): array
    {
        $record = [];
        foreach ($this->fields() as $name => $field) {
            $record[$name] = match ($field['type']) {
                'number', 'money'                     => 0,
                'checkbox'                            => 0,
                'list', 'gallery', 'repeater', 'tags' => [],
                'select'                              => array_key_first($this->resolveOptions($field['options'] ?? [])) ?? '',
                default                               => '',
            };
        }
        $record['id'] = 0;

        if (array_key_exists('author', $record)) {
            $record['author'] = 'Mega Plus Travel Desk';
        }
        if (array_key_exists('published_at', $record)) {
            $record['published_at'] = date('Y-m-d H:i');
        }
        if (array_key_exists('departure_city', $record)) {
            $record['departure_city'] = 'Kathmandu';
        }

        return $record;
    }

    /** Flatten the grouped field map. */
    private function fields(): array
    {
        $fields = [];
        foreach ((array) $this->spec['groups'] as $group) {
            foreach ($group as $name => $field) {
                $fields[$name] = $field;
            }
        }
        return $fields;
    }

    /** Read the submitted form into a row the model can store. */
    private function collect(): array
    {
        $data = [];

        foreach ($this->fields() as $name => $field) {
            $type = (string) $field['type'];

            if ($type === 'checkbox') {
                $data[$name] = empty($_POST[$name]) ? 0 : 1;
                continue;
            }

            if ($type === 'list' || $type === 'gallery') {
                $raw = (string) ($_POST[$name] ?? '');
                $data[$name] = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $raw) ?: [])));
                continue;
            }

            if ($type === 'tags') {
                $raw = (string) ($_POST[$name] ?? '');
                $data[$name] = array_values(array_filter(array_map('trim', explode(',', $raw))));
                continue;
            }

            if ($type === 'repeater') {
                $rows = (array) ($_POST[$name] ?? []);
                $clean = [];
                foreach ($rows as $row) {
                    if (!is_array($row)) {
                        continue;
                    }
                    $row = array_map(static fn ($v) => trim((string) $v), $row);
                    if (implode('', $row) === '') {
                        continue;
                    }
                    $clean[] = $row;
                }
                $data[$name] = $clean;
                continue;
            }

            if (!array_key_exists($name, $_POST)) {
                continue;
            }

            $value = $_POST[$name];
            $value = is_array($value) ? '' : trim((string) $value);

            $data[$name] = match ($type) {
                'number', 'money' => $value === '' ? 0 : (float) $value,
                default           => $value,
            };
        }

        // destination_id is a foreign key: an empty choice must be NULL, not 0.
        if (array_key_exists('destination_id', $data)) {
            $data['destination_id'] = (int) $data['destination_id'] ?: null;
        }

        // A slug is never left to chance.
        if (array_key_exists('slug', $data)) {
            $source = (string) ($data['slug'] ?: $data['title'] ?? $data['name'] ?? '');
            $data['slug'] = slugify($source);
        }

        return $data;
    }

    /** @return string|null an error message, or null when the record is fine */
    private function validate(array $data, ?int $id): ?string
    {
        foreach ($this->fields() as $name => $field) {
            if (empty($field['required'])) {
                continue;
            }
            $value = $data[$name] ?? '';
            if ($value === '' || $value === [] || ($field['type'] === 'money' && (float) $value <= 0 && $name === 'price')) {
                return (string) $field['label'] . ' is required.';
            }
        }

        if (!empty($data['slug'])) {
            $table = $this->table();
            $clash = Database::scalar(
                'SELECT COUNT(*) FROM ' . $table . ' WHERE slug = ?' . ($id ? ' AND id <> ' . $id : ''),
                [$data['slug']]
            );
            if ((int) $clash > 0) {
                return 'That URL slug is already used by another record. Change it and save again.';
            }
        }

        // A discount with no end date would run forever, which is exactly what
        // the brief asked us not to do.
        if (($data['discount_percent'] ?? 0) > 0 && empty($data['valid_until'])) {
            return 'A discount needs an end date. Set "Offer valid until" or clear the discount.';
        }
        if (!empty($data['old_price']) && (float) $data['old_price'] <= (float) ($data['price'] ?? 0)) {
            return 'The price before discount must be higher than the current price, or left at zero.';
        }

        return null;
    }

    private function titleOf(array $record): string
    {
        return (string) ($record['title'] ?? $record['name'] ?? ('#' . ($record['id'] ?? '?')));
    }

    private function onStatus(): string
    {
        return $this->key === 'testimonials' ? 'approved' : ($this->key === 'banners' ? 'active' : 'published');
    }

    private function offStatus(): string
    {
        return $this->key === 'testimonials' ? 'pending' : ($this->key === 'banners' ? 'inactive' : 'draft');
    }

    /** Named option sets the field map refers to by string. */
    private function optionSets(): array
    {
        return [
            'destinations'         => Destination::options(),
            'package_categories'   => array_map(static fn ($c) => $c['label'], Package::CATEGORIES),
            'package_difficulties' => Package::DIFFICULTIES,
            'icons'                => array_combine(Icon::names(), Icon::names()),
        ];
    }

    private function resolveOptions(mixed $options): array
    {
        if (is_string($options)) {
            return $this->optionSets()[$options] ?? [];
        }
        return (array) $options;
    }
}
