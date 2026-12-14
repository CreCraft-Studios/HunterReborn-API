<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Hunter Reborn</title>
        <link rel="icon" type="image/png" href="<?php echo $_ENV["HOST"];?>/images/icon.png">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
        <script src="https://accounts.google.com/gsi/client" async defer></script>
    </head>
    <body>
        <div class="modal fade show" id="login" role="dialog" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen">
                <div class="modal-content" style="background-color: #111; color: #BBB; display: flex; justify-content: center;">
                    <div class="modal-header">
                        <h5 class="modal-title">Signup / Login</h5>
                        <button type="button" id="btnClose" class="btn-close" aria-label="Close" style="background-color: white;"></button>
                    </div>
                    <div class="modal-body">
                        <center>
                            <p>Choose your sign in method<br>More providers will be added over time</p>
                            <?php
                                if (!empty($_ENV["AUTH_GOOGLE_CLIENT_ID"]) && $_ENV["AUTH_GOOGLE_CLIENT_ID"]!==null) {?>
                                <div id="g_id_onload" data-client_id="<?php echo $_ENV["AUTH_GOOGLE_CLIENT_ID"];?>" data-ux_mode="redirect" data-login_uri="<?php echo $_ENV["API"];?>/auth/google" data-auto_prompt="false">
                                </div>
                                <div class="g_id_signin" data-type="standard" data-size="large" data-theme="outline" data-text="continue_with" data-shape="rectangular" data-logo_alignment="left">
                                </div>
                                <?php } ?>

                            <p>By creating an account you agree to the <a style="color: #f9370d;" href="<?php echo $_ENV["HOST"];?>/#terms" target="_blank" rel="noopener noreferrer">Terms of Use</a> and <a style="color: #f9370d;" href="<?php echo $_ENV["HOST"];?>/#privacy" target="_blank"  rel="noopener noreferrer">Privacy Policy</a></p>
                        </center>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js" integrity="sha384-89aa4glufciPv46aKltztWQEmk+Tu9W2RhzXr6VcnUUEub7F8+06RcL2RYLCOHUq" crossorigin="anonymous"></script>
        <script>
            (function(){
                document.getElementById("btnClose").addEventListener("click", ()=>{window.close();});

                const mod = bootstrap.Modal.getOrCreateInstance(document.getElementById("login"));
                mod.show();
            })();
        </script>
    </body>
</html>