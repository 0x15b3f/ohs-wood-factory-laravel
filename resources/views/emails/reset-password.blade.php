<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head><meta charset="utf-8"><title>إعادة تعيين كلمة المرور</title></head>
<body style="margin:0;padding:24px;background:#f7f9ff;font-family:Cairo,Tahoma,Arial,sans-serif;color:#0b1d2b;">
  <div style="max-width:520px;margin:0 auto;background:#ffffff;border-radius:12px;padding:28px;box-shadow:0 1px 3px rgba(0,0,0,0.08);">
    <h1 style="margin:0 0 12px;font-size:20px;color:#00253d;">إعادة تعيين كلمة المرور</h1>
    <p style="margin:0 0 12px;font-size:14px;line-height:22px;">أهلاً {{ $name }}،</p>
    <p style="margin:0 0 20px;font-size:14px;line-height:22px;">
      وصلنا طلب لإعادة تعيين كلمة المرور على حسابك في منصة السلامة والصحة المهنية.
      اضغط على الزر تحت لتعيين كلمة مرور جديدة. الرابط صالح {{ $expires }} دقيقة ويشتغل مرة واحدة بس.
    </p>
    <p style="margin:0 0 20px;">
      <a href="{{ $url }}" style="display:inline-block;background:#183b56;color:#ffffff;text-decoration:none;padding:12px 22px;border-radius:8px;font-size:14px;">تعيين كلمة مرور جديدة</a>
    </p>
    <p style="margin:0 0 8px;font-size:12px;color:#42474d;line-height:20px;">لو الزر مش شغال، انسخ الرابط ده في المتصفح:</p>
    <p style="margin:0 0 20px;font-size:12px;color:#006590;word-break:break-all;direction:ltr;text-align:left;">{{ $url }}</p>
    <p style="margin:0;font-size:12px;color:#73777e;line-height:20px;">
      لو ما طلبتش تغيير كلمة المرور، تجاهل الرسالة دي؛ كلمة مرورك الحالية زي ما هي.
    </p>
  </div>
</body>
</html>
