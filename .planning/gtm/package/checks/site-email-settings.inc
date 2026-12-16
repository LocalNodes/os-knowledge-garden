// Append to the END of the THROWAWAY site's settings.php, inside its PHP block.
$settings['site_email_checks'] = TRUE;
$config['symfony_mailer.settings']['default_transport'] = 'smtp';
$config['symfony_mailer.mailer_transport.smtp']['configuration']['dsn'] = 'smtp://mailpit:1025';
$config['system.site']['mail'] = 'site@example.invalid';
$config['automated_cron.settings']['interval'] = 0;
$config['activity_send.settings']['activity_send_offline_window'] = 0;
