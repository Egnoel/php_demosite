<?php include __DIR__ . '/../partials/head.php'; ?>
<?php include __DIR__ . '/../partials/nav.php'; ?>
<?php include __DIR__ . '/../partials/banner.php'; ?>

<main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">

        <p class="mb-6">
            <a href="/notes" class="text-blue-500 underline">
                go back...
            </a>
        </p>
        <p class="mt-2 text-blue-500"><?= htmlspecialchars($note['body']) ?></p>

        <footer class="mt-6">
            <a href="/note/edit?id=<?= $note['id']?>" class="rounded-md bg-gray-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 hover:bg-gray-200 focus-visible:outline-indigo-200">Edit</a>
        </footer>
    </div>
</main>

<?php include __DIR__ . '/../partials/footer.php'; ?>