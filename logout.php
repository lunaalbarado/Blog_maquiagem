<?php function logout()
{
    session_destroy();
    header('Location: ../../index.php?sucesso=0');
    return false;
}
?>