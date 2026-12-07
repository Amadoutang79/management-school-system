<h1>Nouveau message depuis le site public</h1>

<p><strong>Nom :</strong> {{ $contact['name'] }}</p>
<p><strong>Courriel :</strong> {{ $contact['email'] }}</p>
<p><strong>Téléphone :</strong> {{ $contact['phone'] ?? 'Non renseigné' }}</p>
<p><strong>Sujet :</strong> {{ $contact['subject'] }}</p>

<h2>Message</h2>
<p>{!! nl2br(e($contact['message'])) !!}</p>
