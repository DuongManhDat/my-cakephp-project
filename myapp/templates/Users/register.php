<div class="container" style="max-width: 400px; margin: 50px auto;">
    <h2 style="text-align: center;">Đăng ký tài khoản</h2>

    <?= $this->Form->create(null, ['url' => ['controller' => 'Users', 'action' => 'register'], 'method' => 'post']) ?>

    <div class="form-group" style="margin-bottom: 15px;">
        <?= $this->Form->control('email', [
            'label' => 'Email',
            'type' => 'email',
            'required' => true,
            'class' => 'form-control',
            'placeholder' => 'Nhập email của bạn'
        ]) ?>
    </div>

    <div class="form-group" style="margin-bottom: 15px;">
        <?= $this->Form->control('password', [
            'label' => 'Mật khẩu',
            'type' => 'password',
            'required' => true,
            'class' => 'form-control',
            'placeholder' => 'Nhập mật khẩu'
        ]) ?>
    </div>

    <div class="form-group" style="text-align: center; margin-top: 20px;">
        <?= $this->Form->button(__('Đăng ký'), ['class' => 'btn btn-primary w-100']) ?>
    </div>

    <?= $this->Form->end() ?>

    <p style="text-align:center; margin-top: 15px;">
        Đã có tài khoản? <a href="<?= $this->Url->build(['controller' => 'Auth', 'action' => 'login']) ?>">Đăng nhập</a>
    </p>
</div>
