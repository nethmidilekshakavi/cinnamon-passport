<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#FBF6EA;font-family:Arial,Helvetica,sans-serif;color:#14241B;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#FBF6EA;padding:24px 0;">
        <tr>
            <td align="center">
                <table width="560" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="background:#14503A;padding:24px;text-align:center;">
                            <span style="color:#E3B04B;font-size:24px;font-weight:bold;">Cinnamon Trust</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <h2 style="margin:0 0 12px 0;color:#14503A;">Hi {{ $user->name }},</h2>
                            @if ($intent === 'seller')
                                <p style="font-size:15px;line-height:1.6;">Thank you for joining Cinnamon Trust as a <strong>seller</strong>. Your account is ready.</p>
                                <p style="font-size:15px;line-height:1.6;">Next steps:</p>
                                <ol style="font-size:15px;line-height:1.8;">
                                    <li>Create your brand profile and add your logo.</li>
                                    <li>Add your cinnamon products with quality details.</li>
                                    <li>Receive orders from buyers and mark them as shipped.</li>
                                </ol>
                                <p style="text-align:center;margin:28px 0;">
                                    <a href="{{ url('/sell') }}" style="background:#E3B04B;color:#14241B;padding:12px 28px;border-radius:999px;text-decoration:none;font-weight:bold;">Set up my brand</a>
                                </p>
                            @else
                                <p style="font-size:15px;line-height:1.6;">Thank you for joining Cinnamon Trust as a <strong>buyer</strong>. Your account is ready.</p>
                                <p style="font-size:15px;line-height:1.6;">Browse Sri Lankan cinnamon sticks, powder, tea, oil, balm and perfume from verified brands, and rate sellers after your order arrives.</p>
                                <p style="text-align:center;margin:28px 0;">
                                    <a href="{{ route('market.index') }}" style="background:#E3B04B;color:#14241B;padding:12px 28px;border-radius:999px;text-decoration:none;font-weight:bold;">Browse the marketplace</a>
                                </p>
                            @endif
                            @if ($intent !== 'seller')
                            <p style="font-size:14px;line-height:1.6;">Want to sell your own cinnamon? You can set up your brand any time: <a href="{{ url('/sell') }}" style="color:#14503A;font-weight:bold;">Sell on Cinnamon Trust</a></p>
                            @endif
                            <p style="font-size:12px;color:#777;">If you did not create this account, you can ignore this email.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>