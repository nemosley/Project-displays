<?php
/**
 * Author: Benjamin Egger-Torke
 * Date: 12/11/25
 * File: login.class.php
 * Description:
 **/

class LoginView extends View
{
    public function display(?string $error = null): void
    {
        $this->header("Login");
        ?>
        <div class="container" style="max-width: 500px; margin-top: 40px;">

            <?php if (!empty($error)): ?>
                <div style="color: #b00020; font-weight: 600; margin-bottom: 12px;">
                    ❌ <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>index.php?url=user/loginSubmit" method="POST">

                <div class="form-group mb-3">
                    <label>Username</label>
                    <input type="text"
                           name="username"
                           class="form-control"
                           required>
                </div>

                <div class="form-group mb-3">
                    <label>Password</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           required>
                </div>

                <button class="btn btn-primary" type="submit">Login</button>

            </form>
        </div>
        <?php
        $this->footer();
    }
}
