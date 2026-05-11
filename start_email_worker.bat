@echo off
echo ================================================
echo   Smart Farm - Demarrage du serveur de mails
echo ================================================
echo.
echo Le worker Messenger va demarrer pour traiter les emails...
echo Laissez cette fenetre ouverte pendant votre session.
echo Fermez-la avec CTRL+C quand vous avez termine.
echo.
cd /d "c:\Users\Administrateur\Downloads\Smart_Farm_Dev\Smart_Farm_Dev"
php bin/console messenger:consume async -vv
pause
