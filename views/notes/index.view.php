<?php include __DIR__ . '/../partials/head.php'; ?>
<?php include __DIR__ . '/../partials/nav.php'; ?>
<?php include __DIR__ . '/../partials/banner.php'; ?>

<main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <ul>
            <?php foreach ($notes as $note): ?>
                <li class="text-gray-400">
                    <a href="/note?id=<?php echo urlencode($note['id']); ?>" class="text-blue-500 hover:underline">
                        <?php echo htmlspecialchars($note['body']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="mt-6">
            <a href="/notes/create" class="text-blue-500 hover:underline">Create Note</a>
        </p>
    </div>
</main>

<?php include __DIR__ . '/../partials/footer.php'; ?>