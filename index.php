<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forms</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Cambria, Georgia, 'Times New Roman', serif;
            margin: 0;
            padding: 2rem;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%);
            min-height: 100vh;
            color: #2c3e50;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            margin-bottom: 2rem;
            font-size: 1.75rem;
            font-weight: 700;
            color: #1a252f;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.5rem;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 1.5rem;
            text-decoration: none;
            color: inherit;
            display: block;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #e8ecef;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.12);
        }
        .card-title {
            margin: 0 0 0.5rem 0;
            font-size: 1.25rem;
            font-weight: 600;
            color: #2d5016;
        }
        .card-desc {
            margin: 0;
            font-size: 0.9rem;
            color: #5a6c7d;
            line-height: 1.5;
        }
        .card-icon {
            margin-bottom: 0.75rem;
        }
        .card-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Forms</h1>
        <div class="cards">
            <a href="travel/travel.html" class="card">
                <div class="card-icon"><img src="travel/travel.png" alt="Travel"></div>
                <h2 class="card-title">Travel</h2>
                <p class="card-desc">Travel Order Generator — request and manage travel orders.</p>
            </a>

            <a href="accomplishment/accomplishment.html" class="card">
                <div class="card-icon"><img src="accomplishment/accomplishment.png" alt="Accomplishment"></div>
                <h2 class="card-title">Accomplishment</h2>
                <p class="card-desc">Accomplishment Form Generator - generate accomplishment forms.</p>
            </a>
            <!-- Add more form cards here as needed, e.g.:
            <a href="contact/contact.html" class="card">
                <div class="card-icon">📧</div>
                <h2 class="card-title">Contact</h2>
                <p class="card-desc">Contact form.</p>
            </a>
            -->
        </div>
    </div>
</body>
</html>
