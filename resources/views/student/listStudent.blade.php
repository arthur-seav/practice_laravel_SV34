<div>
    <!-- Smile, breathe, and go slowly. - Thich Nhat Hanh -->
    <style>
        .container {
            max-width: 480px; margin: 48px auto; padding: 32px;
            background: #fff; border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            font-family: system-ui, sans-serif;
        }
        .container h1 {
            font-size: 1.25rem; letter-spacing: .05em; color: #1e293b;
            margin: 0 0 24px; padding-bottom: 12px; border-bottom: 2px solid #3b82f6;
        }
        .container ul { list-style: none; padding: 0; margin: 0; }
        .container li + li { margin-top: 8px; }
        .container a {
            display: block; padding: 12px 16px; border-radius: 8px;
            background: #f1f5f9; color: #334155; text-decoration: none;
            transition: background .2s, color .2s, transform .2s;
        }
        .container a:hover { background: #3b82f6; color: #fff; transform: translateX(4px); }
    </style>

    <div class="container">
        <h1>LIST STUDENT INFORMATION FORM</h1>
        <ul>
            <li><a href="{{ url('/student/1') }}">Student 1</a></li>
            <li><a href="{{ url('/student/2') }}">Student 2</a></li>
            <li><a href="{{ url('/student/3') }}">Student 3</a></li>
            <li><a href="{{ url('/student/4') }}">Student 4</a></li>
            <li><a href="{{ url('/student/5') }}">Student 5</a></li>
        </ul>
    </div>
</div>