<!DOCTYPE html>
<html>
<head>
    <title>Mon Portfolio</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f2f2;
        }

        .header {
            background: #333;
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
        }

        .photo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 3px solid white;
            margin-right: 15px;
            object-fit: cover;
        }

        .container {
            padding: 15px;
        }

        .card {
            background: #ddd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        a {
            color: blue;
        }

        .footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 10px;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <!-- PHOTO -->
    <img src="333.jpg" class="photo">

    <div>
        <h2>Mon Portfolio</h2>
        <p>Mukendi Tshibanda Dan</p>
        <small>Étudiant en Génie Logiciel</small>
    </div>
</div>

<!-- CONTENU -->
<div class="container">

    <div class="card">
        <h2>À propos de moi</h2>
        <p>
            Je suis étudiant en génie logiciel. Je m'intéresse au développement web et aux technologies informatiques.
        </p>
    </div>

    <div class="card">
        <h2>Mes compétences</h2>
        <ul>
            <li>HTML</li>
            <li>CSS</li>
            <li>SQL</li>
            <li>Programmation</li>
            <li>laravel</li>
        </ul>
    </div>

    <div class="card">
        <h2>Mes projets</h2>
        <p>Création d'un site portfolio simple en HTML et CSS.</p>
    </div>

    <div class="card">
        <h2>Contact</h2>
        <a href="/contact">Envoyer un message</a>
    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    Contact : mukendi@email.com
</div>

</body>
</html>