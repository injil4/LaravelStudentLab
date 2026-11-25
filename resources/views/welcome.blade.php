<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tasks for Today</title>
    <style>
        :root {
            --cream: #fff8ed;
            --blush: #ffeaf3;
            --pink: #f7bad2;
            --rose: #922653;
            --magenta: #d63384;
            --text: #58283e;
            --border: #efc8d8;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--text);
            background: linear-gradient(135deg, var(--cream), var(--blush), var(--pink));
            font-family: "Segoe UI", Arial, sans-serif;
        }

        a { color: inherit; }

        .page { width: min(1100px, calc(100% - 32px)); margin: 0 auto; padding: 24px 0 40px; }

        .navigation {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 14px 18px;
            border: 1px solid rgba(255,255,255,.8);
            border-radius: 18px;
            background: rgba(255,253,248,.88);
            box-shadow: 0 8px 24px rgba(146,38,83,.08);
        }

        .brand { display: flex; align-items: center; gap: 10px; color: var(--rose); font-size: 20px; font-weight: 800; text-decoration: none; }
        .brand-mark { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 12px; color: var(--cream); background: linear-gradient(135deg, var(--rose), var(--magenta), #f178aa); font-size: 20px; }
        .nav-links { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 10px; }
        .nav-links a { padding: 9px 12px; border-radius: 9px; color: var(--rose); font-size: 14px; font-weight: 650; text-decoration: none; }
        .nav-links a:hover { background: var(--blush); }
        .nav-links .nav-button { color: white; background: var(--rose); }
        .nav-links .nav-button:hover { color: white; background: #782044; }
        .logout-form { display: inline; margin: 0; }
        .logout-button { padding: 9px 12px; border: 0; border-radius: 9px; color: var(--rose); background: transparent; font: inherit; font-size: 14px; font-weight: 650; cursor: pointer; }
        .logout-button:hover { background: var(--blush); }

        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(300px, .9fr);
            align-items: center;
            gap: 42px;
            margin-top: 28px;
            padding: clamp(28px, 6vw, 68px);
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 28px;
            background: rgba(255,253,248,.94);
            box-shadow: 0 18px 45px rgba(146,38,83,.12);
        }

        .eyebrow { margin: 0 0 14px; color: var(--magenta); font-size: 12px; font-weight: 800; letter-spacing: 1.5px; }
        h1 { max-width: 620px; margin: 0; color: var(--rose); font-size: clamp(38px, 6vw, 64px); line-height: 1.05; letter-spacing: -2px; }
        .intro { max-width: 540px; margin: 20px 0 0; color: #74435a; font-size: 17px; line-height: 1.7; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
        .button { display: inline-flex; min-height: 46px; align-items: center; justify-content: center; padding: 12px 18px; border: 1px solid var(--rose); border-radius: 12px; color: white; background: linear-gradient(120deg, var(--rose), var(--magenta)); box-shadow: 0 6px 16px rgba(146,38,83,.17); font-size: 14px; font-weight: 700; text-decoration: none; }
        .button:hover { background: #782044; }
        .button.secondary { color: var(--rose); background: var(--cream); box-shadow: none; }
        .button.secondary:hover { background: var(--blush); }

        .preview {
            padding: 22px;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: linear-gradient(150deg, #fff8ed, #fff0f6);
            box-shadow: 0 14px 30px rgba(146,38,83,.10);
            transform: rotate(1deg);
        }

        .preview-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .preview-title { margin: 0; color: var(--rose); font-size: 18px; font-weight: 800; }
        .preview-star { color: #d18a2e; font-size: 22px; }
        .task-row { display: flex; align-items: center; gap: 12px; margin-top: 10px; padding: 14px; border: 1px solid #f2d8e3; border-radius: 12px; background: #fffdf8; }
        .task-dot { display: grid; width: 22px; height: 22px; flex: 0 0 22px; place-items: center; border: 2px solid #d98aac; border-radius: 50%; color: white; font-size: 13px; }
        .task-dot.done { border-color: var(--rose); background: var(--rose); }
        .task-name { flex: 1; color: var(--text); font-size: 14px; font-weight: 650; }
        .task-state { padding: 5px 9px; border: 1px solid #efb3ce; border-radius: 999px; color: var(--rose); background: var(--blush); font-size: 11px; font-weight: 750; }
        .preview-note { margin: 14px 2px 0; color: #8a5269; font-size: 12px; }

        footer { padding: 20px 8px 0; color: #8a5269; font-size: 13px; text-align: center; }

        @media (max-width: 760px) {
            .hero { grid-template-columns: 1fr; gap: 30px; }
            .preview { max-width: 520px; width: 100%; margin: 0 auto; }
        }

        @media (max-width: 520px) {
            .page { width: min(100% - 22px, 1100px); padding-top: 12px; }
            .navigation { align-items: flex-start; flex-direction: column; padding: 14px; }
            .nav-links { justify-content: flex-start; }
            .hero { margin-top: 16px; padding: 25px 19px; border-radius: 20px; }
            h1 { font-size: 42px; letter-spacing: -1.4px; }
            .intro { font-size: 15px; }
            .hero-actions .button { width: 100%; }
            .preview { padding: 15px; }
            .task-row { padding: 11px; }
            .task-state { font-size: 10px; }
        }
    </style>
</head>
<body>
    <div class="page">
        <header class="navigation">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">★</span>
                <span>Tasks for Today</span>
            </a>

            <nav class="nav-links" aria-label="Main navigation">
                <a href="{{ route('tasks.index') }}">Task List</a>
                <a href="{{ route('about') }}">About</a>
                @auth
                    <form class="logout-form" action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="logout-button" type="submit">Log out</button>
                    </form>
                @else
                    @if (\Illuminate\Support\Facades\Route::has('login'))
                        <a href="{{ route('login') }}">Log in</a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('register'))
                        <a class="nav-button" href="{{ route('register') }}">Register</a>
                    @endif
                @endauth
            </nav>
        </header>

        <main class="hero">
            <section>
                <p class="eyebrow">A CALMER WAY TO PLAN YOUR DAY</p>
                <h1>Make room for what matters today.</h1>
                <p class="intro">Keep your tasks in one simple place. Check what’s pending, mark finished tasks as done, and archive the ones you no longer need.</p>
                <div class="hero-actions">
                    <a class="button" href="{{ route('tasks.index') }}">View the task list</a>
                    @guest
                        @if (\Illuminate\Support\Facades\Route::has('login'))
                            <a class="button secondary" href="{{ route('login') }}">Log in to manage tasks</a>
                        @endif
                    @endguest
                </div>
            </section>

            <aside class="preview" aria-label="Example task list preview">
                <div class="preview-header">
                    <h2 class="preview-title">Today’s focus</h2>
                    <span class="preview-star" aria-hidden="true">✦</span>
                </div>
                <div class="task-row">
                    <span class="task-dot" aria-hidden="true"></span>
                    <span class="task-name">Plan the day</span>
                    <span class="task-state">Pending</span>
                </div>
                <div class="task-row">
                    <span class="task-dot done" aria-hidden="true">✓</span>
                    <span class="task-name">Finish an assignment</span>
                    <span class="task-state">Done</span>
                </div>
                <div class="task-row">
                    <span class="task-dot" aria-hidden="true"></span>
                    <span class="task-name">Take a short break</span>
                    <span class="task-state">Pending</span>
                </div>
                <p class="preview-note">Example tasks — your actual list is on the Task List page.</p>
            </aside>
        </main>

        <footer>Small steps still move you forward.</footer>
    </div>
</body>
</html>
