
<nav class="nav">

    <div class="nav-brand">
        <a href="dashboard.php" class="brand-link">
            <span class="brand-icon">🌿</span>
            <span>HabitNest</span>
        </a>
    </div>

    <div class="nav-links">

        <a href="dashboard.php">
            🏠 Dashboard
        </a>

        <a href="add_habit.php">
            ➕ Add Habit
        </a>

        <a href="view_habits.php">
            📋 My Habits
        </a>

        <form method="POST" action="logout.php" style="display:inline; margin:0;">

    <input type="hidden" name="csrf_token"
           value="<?php echo generate_csrf_token(); ?>">

    <button type="submit" class="logout-link"
        style="
            border: none;
            outline: none;
            box-shadow: none;
            background: transparent;
            appearance: none;
            -webkit-appearance: none;
            display: inline-block;
            padding: 9px 13px;
            margin: 0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
        ">
        🚪 Logout
    </button>

</form>

    </div>

</nav>
