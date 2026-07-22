<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office" style="width:100%;font-family:lato, 'helvetica neue', helvetica, arial, sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;padding:0;Margin:0">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <meta name="x-apple-disable-message-reformatting">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="telephone=no" name="format-detection">
    <title>Form de Contacto</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@200;300;400;600;700;800;900&amp;display=swap" rel="stylesheet">

    <style type="text/css">
        /* .list.list-ordened {
            counter-reset: custom-counter;
            list-style: none;
        }

        .list.list-ordened.list-ordened-style-3 li:before {
            background-color: #08c;
        }

        .list.list-ordened.list-ordened-style-3 li:before {
            color: #fff;
            border: 0;
        }

        .list.list-ordened.list-ordened-style-3 li {
            padding-left: 32px;
        }

        .list.list-ordened li {
            position: relative;
            padding-left: 22px;
        }

        .list li {
            margin-bottom: 13px;
        }

        li {
            line-height: 24px;
        } */
    </style>
</head>

<body style="text-align: center;margin: 20px auto;width: 650px;font-family:'Nunito Sans', sans-serif;background-color: #fff;display: block;position: relative;">

    <table align="center" border="0" cellpadding="0" cellspacing="0" style="background-color: #fff; width: 100%; margin: 0; padding: 0; box-sizing: border-box;  border-collapse: collapse;border-spacing: 0;">

        <tbody>

            <tr class="header" style="display: block; text-align: center; padding: 16px 0; padding-top: 0;">
                <td align="center" valign="center" style="background-color:rgb(237, 237, 237); padding: 16px 0; display: block; text-align: center;">
                    <img style=" width: 225px; height: auto;" src="https://portal.histomedic.mx/Assets/img/logo_ni.png" class="main-logo">
                </td>
            </tr>

            <tr>
                <td class="section-t" style="position: relative; padding: 0 12px;   margin-top: 12px; display: block;">
                    <table style="width: 100%;  border-collapse: collapse;border-spacing: 0;">
                        <tbody>
                            <tr>
                                <td>
                                    <h1 class="heading-1" style="margin-bottom: 18px;font-weight: bold;font-size: 20px;line-height: 12px;color: #2d529f;">Hola <?= $data['nombre_usuario']; ?></h1>
                                    <p class="pera" style="font-weight: 500;font-size: 14px;line-height: 1.4;text-align: center;color:rgb(28, 52, 102);margin-bottom: -4px;margin: 0 35px;">
                                        Ha sido creada su cuenta para acceder al <strong>Sistema HistoMedic Web</strong>, para el seguimiento de sus pacientes Hospitalizados en <strong><?= $data['nombre_clinica']; ?></strong>,
                                        <br> puede entrar al sistema dando clic en el botón de abajo,
                                        colocando el usuario y contraseña asignados como se muestra:
                                    </p>

                                </td>
                            </tr>

                            <tr>
                                <td class="section-t" style="padding: 0px 30px;   margin-top: 24px; display: block;">
                                    <h1 class="heading-1" style="margin-bottom: 6px; font-weight: bold; font-size: 16px; line-height: 12px; color: #2d529f;">Datos de Acceso:</h1>

                                    <div style="margin: 0 auto;width:95%">

                                        <ul class="list list-icons list-primary list-side-borders mt-5" style="margin-top:20px;border-left: 1px solid #e9edf1;padding-left: 10px; list-style: none;padding-right: 0;">

                                            <li style="margin-bottom: 13px;line-height: 24px;">
                                                <div style="display: flex; justify-content: start; align-items: center;">
                                                    <img src="https://portal.histomedic.mx/Assets/img/vineta_his.svg" alt="user" border="0" style="width: 18px; height: 18px;margin-right:5px;">
                                                    <span>Usuario: <strong><?= $data['usuario']; ?></strong></span>
                                                </div>
                                            </li>
                                            <hr style="background: rgba(0, 136, 204, 0.6);border: 0;height: 1px;margin: 0px 0px 5px 0px;opacity: 1;">
                                            <li style="margin-bottom: 13px;line-height: 24px;">
                                                <div style="display: flex; justify-content: start; align-items: center;">
                                                    <img src="https://portal.histomedic.mx/Assets/img/vineta_his.svg" alt="user" border="0" style="width: 18px; height: 18px;margin-right:5px;">
                                                    <span>Contraseña: <strong><?= $data['password']; ?></strong></span>
                                                </div>
                                            </li>

                                        </ul>

                                    </div>

                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>


            <tr>
                <td class="section-t" style="padding: 0 12px;margin-top: 24px; display: block;    font-weight: 500;    font-size: 14px;    line-height: 1.4;   text-align: center;color: #e9edf1;">

                    <a href="<?= base_url(); ?>?usuario=<?= $data['usuario']; ?>&pwd=<?= $data['password']; ?>"
                        style="background-color: #e76b0d;
    color: white;
    border: none;
    text-decoration: none;
    padding: 10px;" target=_blank>
                        Iniciar Sesión
                    </a>


                </td>
            </tr>


            <tr>
                <td colspan="2" class="section-t">
                    <table class="footer" style="  border-collapse: collapse; border-spacing: 0; position: relative;width: 100%;">
                        <tbody>
                            <tr>
                                <td class="footer-content" style="background-color:rgb(237, 237, 237);margin-top:24px; display: block;padding: 20px 0;">
                                    <table border="0" cellpadding="0" cellspacing="0" class="footer-social-icon" align="center" style="vertical-align: middle; margin: 0 auto; width: 326px;  border-collapse: collapse;border-spacing: 0;">
                                        <tbody>

                                            <tr style="">
                                                <td style="margin:0 auto;">
                                                    <p class="pera" style="font-weight: 500;font-size: 12px;line-height: 1.1;text-align: center;color: #000;">Derechos Reservados ©2025<br> HistoMedic</p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>


        </tbody>
    </table>


</body>


</html>