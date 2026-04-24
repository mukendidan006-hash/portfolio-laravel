<h2>Messages reçus</h2>

@foreach($messages as $msg)
    <div style="border:1px solid black; margin:10px; padding:10px;">
        <p><strong>Nom :</strong> {{ $msg->name }}</p>
        <p><strong>Email :</strong> {{ $msg->email }}</p>
        <p><strong>Message :</strong> {{ $msg->message }}</p>
    </div>
@endforeach