<!DOCTYPE html>
<html>
<body style="margin:0;padding:24px;background:#FFF8E7;font-family:Arial,Helvetica,sans-serif;color:#14241B;">
  <div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:16px;overflow:hidden;">
    <div style="background:#14503A;padding:24px;text-align:center;">
      <h1 style="margin:0;color:#E3B04B;font-size:24px;">Cinnamon Trust</h1>
    </div>
    <div style="padding:28px;">
      <h2 style="margin-top:0;">We could not approve your brand yet</h2>
      <p>Hello {{ $brand->user?->name }},</p>
      <p>Thank you for applying with <strong>{{ $brand->name }}</strong>. After reviewing your details, we need a few changes first.</p>
      <p style="background:#FFF3CD;padding:12px 16px;border-radius:10px;"><strong>Reason:</strong> {{ $brand->decline_reason }}</p>
      <p>Please update your brand details and send them again. We will review them as soon as possible.</p>
      <p style="text-align:center;margin:28px 0;">
        <a href="{{ $editUrl }}" style="background:#14503A;color:#ffffff;text-decoration:none;padding:12px 26px;border-radius:999px;font-weight:bold;">Edit my brand details</a>
      </p>
      <p style="color:#666;font-size:13px;">Cinnamon Trust, 31/3 Jayasinha Mawatha, Beruwala &middot; 077 272 8738</p>
    </div>
  </div>
</body>
</html>