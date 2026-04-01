<p>Nouveau message de contact</p>
<p><strong>Nom:</strong> {{ $contactMessage->full_name }}</p>
<p><strong>Email:</strong> {{ $contactMessage->email }}</p>
<p><strong>Téléphone:</strong> {{ $contactMessage->phone ?? '-' }}</p>
<p><strong>Sujet:</strong> {{ $contactMessage->subject }}</p>
<p><strong>Message:</strong><br>{{ $contactMessage->message }}</p>
