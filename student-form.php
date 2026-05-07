<section class="panel">
    <form class="student-form" method="post" novalidate>
        <label>
            Full name
            <input
                type="text"
                name="full_name"
                value="<?= e($values['full_name']) ?>"
                required
                minlength="2"
                maxlength="80"
                pattern="[A-Za-z\s'-]{2,80}"
            >
            <span class="error"><?= e($errors['full_name'] ?? '') ?></span>
        </label>

        <label>
            Email
            <input
                type="email"
                name="email"
                value="<?= e($values['email']) ?>"
                required
                maxlength="120"
            >
            <span class="error"><?= e($errors['email'] ?? '') ?></span>
        </label>

        <label>
            Course
            <input
                type="text"
                name="course"
                value="<?= e($values['course']) ?>"
                required
                minlength="2"
                maxlength="80"
                pattern="[A-Za-z0-9\s#&().+\-]{2,80}"
            >
            <span class="error"><?= e($errors['course'] ?? '') ?></span>
        </label>

        <label>
            Phone
            <input
                type="tel"
                name="phone"
                value="<?= e($values['phone']) ?>"
                required
                minlength="7"
                maxlength="20"
                pattern="[0-9+\s-]{7,20}"
            >
            <span class="error"><?= e($errors['phone'] ?? '') ?></span>
        </label>

        <div class="form-actions">
            <button class="button" type="submit">Save record</button>
            <a class="button secondary" href="index.php">Cancel</a>
        </div>
    </form>
</section>

