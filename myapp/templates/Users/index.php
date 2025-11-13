<?php
$currentUser = $this->request->getAttribute('identity');
?>
<h1>Danh sách Users</h1>

<!-- Nút đăng xuất -->
<div style="text-align: right; margin-bottom: 15px;">
    <?= $this->Html->link('Đăng xuất', ['controller' => 'Users', 'action' => 'logout'], ['class' => 'btn btn-danger']) ?>
</div>

<!-- Form thêm user -->
<h3>Thêm User mới</h3>
<?= $this->Form->create(null, ['url' => ['action' => 'add']]) ?>
<?= $this->Form->control('email', ['label' => 'Email']) ?>
<?= $this->Form->control('password', ['label' => 'Password']) ?>
<?= $this->Form->button(__('Thêm'), ['class' => 'btn btn-primary']) ?>
<?= $this->Form->end() ?>

<hr>

<!-- Bảng danh sách users -->
<?php
$currentUser = $this->request->getAttribute('identity');
?>

<table class="table table-bordered">
    <thead>
    <tr>
        <th>ID</th>
        <th>Email</th>
        <th>Hành động</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= h($user->id) ?></td>
            <td>
                <!-- Inline Edit Form -->
                <?= $this->Form->create($user, ['url' => ['action' => 'edit', $user->id]]) ?>
                <?= $this->Form->control('email', ['value' => $user->email, 'label' => false]) ?>
                <?= $this->Form->control('new_password', [
                    'type' => 'password',
                    'label' => false,
                    'placeholder' => 'Nhập password nếu muốn đổi'
                ]) ?>

                <?php if ($currentUser && $currentUser->id !== $user->id): ?>
                    <?= $this->Form->button('Lưu', ['class' => 'btn btn-success btn-sm']) ?>
                <?php endif; ?>

                <?= $this->Form->end() ?>
            </td>
            <td>
                <?php if ($currentUser && $currentUser->id !== $user->id): ?>
                    <?= $this->Form->postLink(
                        'Xóa',
                        ['action' => 'delete', $user->id],
                        [
                            'confirm' => 'Bạn có chắc chắn muốn xóa?',
                            'class' => 'btn btn-danger btn-sm'
                        ]
                    ) ?>
                <?php else: ?>
                    <span class="text-muted">Không thể thao tác</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

