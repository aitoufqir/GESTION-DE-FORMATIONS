<p>Bonjour {{ $enrollment->user->name }},</p>
<p>Votre inscription a été annulée.</p>
<p>Formation : {{ $enrollment->session->training->title_fr }}</p>
<p>Session : {{ $enrollment->session->start_date->format('Y-m-d') }}</p>
