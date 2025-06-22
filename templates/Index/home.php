<h1><?= h($title) ?></h1>

<p>
    Добре дошли в <strong>Image Manager</strong> — мястото, където може лесно да качвате, управлявате и разглеждате вашите снимки.
</p>

<p>
    <?= $this->Html->link('Научи повече за нас', ['controller' => 'Index', 'action' => 'aboutUs'], ['class' => 'button']) ?>
</p>
