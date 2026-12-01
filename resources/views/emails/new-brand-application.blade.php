<!DOCTYPE html>
<html>
<body style="margin:0;padding:24px;background:#FFF8E7;font-family:Arial,Helvetica,sans-serif;color:#14241B;">
  <div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:16px;overflow:hidden;">
    <div style="background:#14503A;padding:24px;text-align:center;">
      <h1 style="margin:0;color:#E3B04B;font-size:22px;">New seller application</h1>
    </div>
    <div style="padding:28px;">
      <p>A new brand is waiting for your approval.</p>
      <table cellpadding="6" style="font-size:14px;border-collapse:collapse;">
        <tr><td><strong>Brand</strong></td><td>{{ $brand->name }}</td></tr>
        <tr><td><strong>Category</strong></td><td>{{ $brand->category ?? '-' }}</td></tr>
        <tr><td><strong>Type</strong></td><td>{{ $brand->brand_type ?? '-' }}</td></tr>
        <tr><td><strong>Location</strong></td><td>{{ $brand->district }}, {{ $brand->country }}</td></tr>
        <tr><td><strong>Owner</strong></td><td>{{ $owner?->name }} ({{ $owner?->email }})</td></tr>
        <tr><td><strong>Business email</strong></td><td>{{ $brand->business_email ?? '-' }}</td></tr>
        <tr><td><strong>Phone</strong></td><td>{{ $brand->contact_phone ?? '-' }}</td></tr>
      </table>
      <p style="text-align:center;margin:28px 0;">
        <a href="{{ $reviewUrl }}" style="background:#14503A;color:#ffffff;text-decoration:none;padding:12px 26px;border-radius:999px;font-weight:bold;">Review and approve</a>
      </p>
      <p style="color:#666;font-size:13px;">You need to be logged in as admin to open the link.</p>
    </div>
  </div>
</body>
</html>