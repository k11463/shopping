<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="utf-8">
</head>
<body style="margin: 0; padding: 0; background-color: #ffffff; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;">

    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="background-color: #ffffff; padding-top: 50px;">
        <tr>
            <td align="center">
                
                <table width="360" border="0" cellspacing="0" cellpadding="0" style="background-color: #ffffff; border-radius: 12px; border: 1px solid #eeeeee; box-shadow: 0 10px 30px rgba(0,0,0,0.08); overflow: hidden;">
                    
                    <tr>
                        <td align="center" style="background-color: #bf0000; padding: 12px 0;">
                            <div style="color: #ffffff; font-size: 14px; font-weight: bold; letter-spacing: 2px; opacity: 0.9;">驗證信件</div>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 35px 25px;">
                            <h2 style="font-size: 20px; color: #333333; margin: 0 0 10px 0; font-weight: bold;">註冊驗證碼</h2>
                            <p style="font-size: 13px; color: #888888; margin: 0 0 25px 0; line-height: 1.5;">
                                感謝註冊 {{ config('app.name') }}<br>
                                請輸入下方驗證碼完成流程
                            </p>

                            <table width="180" border="0" cellspacing="0" cellpadding="0" style="background-color: #fcfcfc; border: 1px solid #f0f0f0; border-radius: 6px;">
                                <tr>
                                    <td align="center" style="padding: 12px 0;">
                                        <div style="font-size: 28px; font-weight: bold; color: #bf0000; letter-spacing: 5px; font-family: 'Courier New', Courier, monospace;">
                                            {{ $code }}
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <p style="font-size: 12px; color: #aaaaaa; margin: 25px 0 0 0;">
                                此驗證碼將於 <span style="color: #bf0000;">10 分鐘</span> 後過期
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding: 15px; background-color: #fafafa; border-top: 1px solid #f5f5f5;">
                            <p style="font-size: 10px; color: #cccccc; margin: 0; letter-spacing: 1px;">
                                SYSTEM GENERATED MAIL
                            </p>
                        </td>
                    </tr>
                </table>

                <div style="height: 50px;"></div>

            </td>
        </tr>
    </table>

</body>
</html>