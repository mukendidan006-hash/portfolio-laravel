HTML
<h2>Contactez-moi</h2>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form method="POST" action="/contact">
    @csrf
    <input type="text" name="name" placeholder="Votre nom"><br><br>
    <input type="email" name="email" placeholder="Votre email"><br><br>
    <textarea name="message" placeholder="Votre message"></textarea><br><br>
    <button type="submit">Envoyer</button>
</form>