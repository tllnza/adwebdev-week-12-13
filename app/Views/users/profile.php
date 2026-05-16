<?php
/**
 * @var string $title
 * @var array<string,mixed>|null $user
 * @var array<int,string>|null $errors
 * @var string|null $success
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
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #111827;
            background: linear-gradient(180deg, #eef2ff 0%, #f8fafc 100%);
        }

        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; }

        .page-shell {
            max-width: 960px;
            margin: 0 auto;
            padding: 28px 20px 40px;
        }

        .card {
            background: rgba(255,255,255,0.96);
            border-radius: 28px;
            padding: 32px;
            box-shadow: 0 36px 80px rgba(15,23,42,0.08);
        }

        .top-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .top-bar h1 {
            margin: 0;
            font-size: clamp(2rem, 2.4vw, 2.4rem);
        }

        .top-bar p {
            margin: 8px 0 0;
            color: #6b7280;
            max-width: 620px;
            font-size: 1rem;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: #4f46e5;
            text-decoration: none;
        }

        .notification {
            border-radius: 18px;
            padding: 18px 20px;
            margin-bottom: 24px;
            font-weight: 500;
        }

        .notification.success { background: #ecfdf5; color: #166534; border: 1px solid #bbf7d0; }
        .notification.error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

        form {
            display: grid;
            gap: 20px;
            grid-template-columns: 1fr;
        }

        .field-group {
            display: grid;
            gap: 10px;
        }

        label {
            font-weight: 700;
            color: #334155;
        }

        input[type="text"], input[type="email"], input[type="file"] {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            padding: 14px 16px;
            background: #f8fafc;
            color: #0f172a;
            font-size: 1rem;
            transition: border-color 150ms ease, box-shadow 150ms ease;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="file"]:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99,102,241,0.12);
            background: #ffffff;
        }

        .preview {
            display: grid;
            gap: 12px;
            align-items: start;
        }

        .preview-frame {
            width: 220px;
            height: 220px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(15,23,42,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f0f0;
        }

        .preview img {
            display: block;
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            object-position: center;
        }

        .button-submit {
            width: fit-content;
            padding: 14px 24px;
            border: none;
            border-radius: 999px;
            background: linear-gradient(135deg, #4338ca, #2563eb);
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            transition: transform 180ms ease, box-shadow 180ms ease;
        }

        .button-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 20px 40px rgba(37,99,235,0.24);
        }

        @media (max-width: 680px) {
            .page-shell { padding: 20px 16px 32px; }
            .card { padding: 24px; }
        }
    </style>
</head>
<body>
    <main class="page-shell">
        <div class="top-bar">
            <div>
                <p class="back-link" href="<?= site_url('users') ?>">&larr; Back to user list</p>
                <h1><?= esc($title) ?></h1>
                <p>Upload a profile picture, verify the fields, and save user data to the directory.</p>
            </div>
        </div>

        <div class="card">
            <?php if (! empty($success)) : ?>
                <div class="notification success"><?= esc((string) $success) ?></div>
            <?php endif ?>

            <?php if (! empty($errors)) : ?>
                <div class="notification error">
                    <ul style="margin:0; padding-left: 1.25rem;">
                        <?php foreach ($errors as $error) : ?>
                            <li><?= esc((string) $error) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>

            <form action="<?= site_url('users/save') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= esc((string) ($user['id'] ?? '')) ?>">

                <div class="field-group">
                    <label for="name">Name</label>
                    <input id="name" type="text" name="name" value="<?= esc((string) old('name', $user['name'] ?? '')) ?>" required>
                </div>

                <div class="field-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="<?= esc((string) old('email', $user['email'] ?? '')) ?>" required>
                </div>

                <div class="field-group">
                    <label for="avatar">Profile Picture</label>
                    <input id="avatar" type="file" name="avatar" accept="image/*">
                </div>

                <?php if (! empty($user['avatar'])) : ?>
                    <div class="preview">
                        <strong>Current image</strong>
                        <div class="preview-frame">
                            <img src="<?= base_url($user['avatar']) ?>" alt="Current avatar">
                        </div>
                    </div>
                <?php endif ?>

                <button type="submit" class="button-submit">Save Profile</button>
            </form>
        </div>
    </main>
</body>
</html>
