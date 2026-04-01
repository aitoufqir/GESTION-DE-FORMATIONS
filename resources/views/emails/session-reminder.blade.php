<p>Bonjour {{ $enrollment->user->name }},</p>
<p>Rappel: votre session commence bientôt.</p>
<p>Formation : {{ $enrollment->session->training->title_fr }}</p>
<p>Date : {{ $enrollment->session->start_date->format('Y-m-d') }}</p>
