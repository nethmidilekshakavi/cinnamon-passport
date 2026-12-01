<!DOCTYPE html>
<html>
<body style="margin:0;padding:24px;background:#FFF8E7;font-family:Arial,Helvetica,sans-serif;color:#14241B;">
  <div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:16px;overflow:hidden;">
    <div style="background:#14503A;padding:24px;text-align:center;">
      <h1 style="margin:0;color:#E3B04B;font-size:24px;">Cinnamon Trust</h1>
    </div>
    <div style="padding:28px;">
      <h2 style="margin-top:0;">Congratulations! Your brand is approved.</h2>
      <p>Hello {{ $brand->user?->name }},</p>
      <p>Good news: <strong>{{ $brand->name }}</strong> has been reviewed and approved by the Cinnamon Trust team. You can now add products and start selling to buyers around the world.</p>
      <p style="text-align:center;margin:28px 0;">
        <a href="{{ $dashboardUrl }}" style="background:#14503A;color:#ffffff;text-decoration:none;padding:12px 26px;border-radius:999px;font-weight:bold;">Open my seller area</a>
      </p>
      <p>Your <strong>welcome card</strong> is ready too. Open it and press Print to keep a copy:</p>
      <p><a href="{{ $cardUrl }}" style="color:#14503A;font-weight:bold;">View and print my welcome card</a></p>
      <p style="color:#666;font-size:13px;">Cinnamon Trust, 31/3 Jayasinha Mawatha, Beruwala &middot; 077 272 8738</p>
    </div>
  </div>
</body>
</html>