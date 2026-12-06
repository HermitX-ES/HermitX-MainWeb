<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Nuevo mensaje de contacto — HermitX</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f4f8; margin: 0; padding: 0; color: #1a1a2e; }
        .wrapper { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .header { background: #1a1a2e; padding: 28px 36px; display: flex; align-items: center; gap: 16px; }
        .header img { height: 36px; }
        .header span { color: #fff; font-size: 18px; font-weight: 700; letter-spacing: -0.3px; }
        .accent { color: #06D6A0; }
        .body { padding: 36px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 99px; font-size: 12px; font-weight: 600; background: #ede9f7; color: #6B46C1; margin-bottom: 24px; }
        .badge.quote   { background: #fff8e6; color: #b97a00; }
        .badge.support { background: #e6f9f4; color: #059669; }
        h2 { font-size: 20px; font-weight: 700; margin: 0 0 6px; color: #1a1a2e; }
        .meta { font-size: 13px; color: #888; margin-bottom: 28px; }
        .meta a { color: #6B46C1; text-decoration: none; }
        .message-box { background: #f7f7fb; border-left: 4px solid #6B46C1; border-radius: 0 8px 8px 0; padding: 20px 24px; font-size: 15px; line-height: 1.7; color: #333; white-space: pre-wrap; }
        .footer { border-top: 1px solid #eee; padding: 20px 36px; font-size: 12px; color: #aaa; text-align: center; }
        .footer a { color: #6B46C1; text-decoration: none; }
        .reply-btn { display: inline-block; margin-top: 24px; padding: 12px 28px; background: #6B46C1; color: #fff; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
<div class="wrapper">

    <div class="header">
        <img src="{{ asset('img/logo-negro.svg') }}" alt="HermitX" style="filter:invert(1);" />
        <span>Hermit<span class="accent">X</span></span>
    </div>

    <div class="body">

        @php
            $typeLabels = ['general' => 'Consulta general', 'quote' => 'Presupuesto', 'support' => 'Soporte técnico'];
            $typeLabel  = $typeLabels[$msgType] ?? $msgType;
        @endphp

        <span class="badge {{ $msgType }}">{{ $typeLabel }}</span>

        <h2>{{ $msgSubject ?: $typeLabel }}</h2>
        <p class="meta">
            De <strong>{{ $senderName }}</strong>
            &lt;<a href="mailto:{{ $senderEmail }}">{{ $senderEmail }}</a>&gt;
            &nbsp;·&nbsp; Idioma: <strong>{{ strtoupper($msgLocale) }}</strong>
        </p>

        <div class="message-box">{{ $msgBody }}</div>

        <a href="mailto:{{ $senderEmail }}?subject=Re: {{ urlencode($msgSubject ?: $typeLabel) }}" class="reply-btn">
            Responder a {{ $senderName }}
        </a>
    </div>

    <div class="footer">
        Este mensaje fue enviado desde el formulario de contacto de
        <a href="https://hermitx.es">hermitx.es</a>
    </div>

</div>
</body>
</html>
