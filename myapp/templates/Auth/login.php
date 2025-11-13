<!-- templates/Auth/login.php -->
<div class="login-container" style="width: 400px; margin: 50px auto; font-family: Arial, sans-serif;">
    <h2 style="text-align:center; margin-bottom: 20px;">Login</h2>

    <?php
    // Hiển thị flash message nếu có
    echo $this->Flash->render();
    ?>

    <?= $this->Form->create(null, ['url' => ['controller' => 'Auth', 'action' => 'login']]) ?>
    <div style="margin-bottom: 15px;">
        <?= $this->Form->control('username', [
            'label' => 'Username',
            'required' => true,
            'placeholder' => 'Enter your username'
        ]) ?>
    </div>

    <div style="margin-bottom: 15px;">
        <?= $this->Form->control('password', [
            'label' => 'Password',
            'required' => true,
            'type' => 'password',
            'placeholder' => 'Enter your password'
        ]) ?>
    </div>

    <div style="text-align:center;">
        <?= $this->Form->button(__('Login'), ['style' => 'padding: 8px 16px; font-size: 16px;']) ?>
    </div>
    <?= $this->Form->end() ?>
</div>
