<?php
/**
 * @var string $title
 * @var array<int,array<string,mixed>>|null $users
 * @var \CodeIgniter\Pager\Pager|null $pager
 * @var string|null $query
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #1f2937;
            background: #eef2ff;
        }

        * { box-sizing: border-box; }

        body { margin: 0; min-height: 100vh; background: linear-gradient(180deg, #eef2ff 0%, #ffffff 100%); }

        .page-shell {
            max-width: 1180px;
            margin: 0 auto;
            padding: 28px 20px 40px;
        }

        .page-header {
            display: grid;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-heading {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
            justify-content: space-between;
        }

        .page-title {
            margin: 0;
            font-size: clamp(2rem, 2.4vw, 2.6rem);
            line-height: 1.05;
        }

        .page-copy {
            color: #4b5563;
            max-width: 660px;
            margin: 0;
            font-size: 1rem;
        }

        .button-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.95rem 1.5rem;
            border-radius: 999px;
            border: none;
            background: linear-gradient(135deg, #4338ca, #2563eb);
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 18px 40px rgba(37, 99, 235, 0.18);
            transition: transform 180ms ease, box-shadow 180ms ease, background 180ms ease;
        }

        .button-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 22px 48px rgba(37, 99, 235, 0.2);
            background: linear-gradient(135deg, #312e81, #2563eb);
        }

        .panel {
            background: #ffffff;
            border-radius: 24px;
            padding: 26px;
            box-shadow: 0 32px 80px rgba(15, 23, 42, 0.08);
        }

        .notification {
            border-radius: 18px;
            padding: 18px 20px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .notification.success { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .notification.error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        .toolbar {
            display: grid;
            gap: 16px;
            margin-bottom: 28px;
        }

        .toolbar-top {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .search-field {
            width: 100%;
            max-width: 420px;
            display: inline-flex;
            gap: 0;
            border-radius: 999px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
        }

        .search-field input {
            flex: 1;
            border: 1px solid #cbd5e1;
            border-radius: 999px 0 0 999px;
            padding: 0.95rem 1rem;
            font-size: 1rem;
            color: #0f172a;
            outline: none;
        }

        .search-field button {
            border: none;
            background: #4338ca;
            color: #ffffff;
            padding: 0 18px;
            font-weight: 700;
            cursor: pointer;
            border-radius: 0 999px 999px 0;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .user-card {
            background: #f8fafc;
            border-radius: 24px;
            padding: 22px;
            display: grid;
            gap: 14px;
            border: 1px solid rgba(99, 102, 241, 0.12);
            transition: transform 180ms ease, box-shadow 180ms ease;
            content-visibility: auto;
            contain: layout style paint;
        }

        .user-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 24px 55px rgba(15, 23, 42, 0.12);
        }

        .user-avatar {
            width: 100%;
            height: 220px;
            border-radius: 24px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #e0e7ff, #eef2ff);
        }

        .user-avatar img {
            display: block;
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            object-position: center;
        }

        .user-details {
            display: grid;
            gap: 8px;
        }

        .user-name {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
            color: #111827;
        }

        .user-email {
            margin: 0;
            color: #475569;
            font-size: 0.95rem;
        }

        .user-meta {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
        }

        .user-id {
            color: #64748b;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .action-link {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
        }

        .pagination-wrap {
            margin-top: 30px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
        }

        .pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 0;
            padding: 0;
            list-style: none;
            justify-content: center;
        }

        .pagination li {
            margin: 0;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 46px;
            padding: 0.85rem 1rem;
            border-radius: 12px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #374151;
            text-decoration: none;
            font-size: 0.95rem;
            transition: background 160ms ease, border-color 160ms ease, color 160ms ease, transform 160ms ease;
        }

        .pagination a:hover,
        .pagination span:hover {
            background: #eef2ff;
            border-color: #c7d2fe;
            transform: translateY(-1px);
        }

        .pagination .active a,
        .pagination .active span {
            background: #4338ca;
            color: #ffffff;
            border-color: #4338ca;
            pointer-events: none;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #64748b;
            font-size: 1rem;
        }

        @media (max-width: 960px) {
            .cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 680px) {
            .page-shell { padding: 20px 16px 32px; }
            .user-avatar { height: 180px; }
            .cards-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <main class="page-shell">
        <section class="page-header">
            <div class="page-heading">
                <div>
                    <p class="badge">Profile System</p>
                    <h1 class="page-title"><?= esc($title) ?></h1>
                </div>
                <a class="button-primary" href="<?= site_url('users/profile') ?>">Create User</a>
            </div>
            <p class="page-copy">Manage the user directory with profile photos, quick search, and paginated browsing.</p>
        </section>

        <div class="panel">
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="notification success"><?= esc((string) session()->getFlashdata('success')) ?></div>
            <?php endif ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="notification error"><?= esc((string) session()->getFlashdata('error')) ?></div>
            <?php endif ?>

            <div class="toolbar">
                <div class="toolbar-top">
                    <form class="search-field" action="<?= site_url('users') ?>" method="get">
                        <input type="search" name="q" value="<?= esc((string) ($query ?? '')) ?>" placeholder="Search users by name or email">
                        <button type="submit">Search</button>
                    </form>
                </div>
            </div>

            <?php if (! empty($users) && is_array($users)) : ?>
                <div class="cards-grid">
                    <?php foreach ($users as $user) : ?>
                        <article class="user-card">
                            <div class="user-avatar">
                                <?php if (! empty($user['avatar'])) : ?>
                                    <img src="<?= base_url((string) $user['avatar']) ?>" alt="Avatar of <?= esc((string) ($user['name'] ?? 'User')) ?>" loading="lazy" decoding="async">
                                <?php else : ?>
                                    <span>No image</span>
                                <?php endif ?>
                            </div>
                            <div class="user-details">
                                <h2 class="user-name"><?= esc((string) ($user['name'] ?? 'Unknown User')) ?></h2>
                                <p class="user-email"><?= esc((string) ($user['email'] ?? 'No email provided')) ?></p>
                            </div>
                            <div class="user-meta">
                                <span class="user-id">ID #<?= esc((string) ($user['id'] ?? '')) ?></span>
                                <a class="action-link" href="<?= site_url('users/profile/' . $user['id']) ?>">Edit profile</a>
                            </div>
                        </article>
                    <?php endforeach ?>
                </div>
            <?php else : ?>
                <div class="empty-state">
                    No users found. Try a different search or create a new profile.
                </div>
            <?php endif ?>

            <div class="pagination-wrap">
                <?= $pager->links() ?>
            </div>
        </div>
    </main>
</body>
</html>
