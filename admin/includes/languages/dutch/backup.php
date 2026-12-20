<?php
/*
  $Id$

  CE Phoenix, E-Commerce made Easy
  https://phoenixcart.org

  Copyright (c) 2022 Phoenix Cart

  Released under the GNU General Public License
*/

const HEADING_TITLE = 'Database Backup Manager';

const TEXT_INFO_BACKUP_REMOVED = <<<'EOT'
<div class="alert alert-warning" role="alert">
  <h5 class="alert-heading">
    <i class="fas fa-exclamation-triangle text-danger me-2"></i>Verouderd
  </h5>
  <p>De ingebouwde back-up- en herstelfunctie is verouderd vanaf <strong>v1.0.9.9</strong>.</p>
  <hr>
  <p>Databasedumps in je shop opslaan vergroot het beveiligingsrisico, en SQL-exports via PHP zijn minder betrouwbaar dan de eigen hulpmiddelen van de database.</p>
  <p><strong>Als je recent hebt bijgewerkt naar v1.0.9.9, staan je database-back-ups mogelijk in %s<br>Download ze naar een veilige plek en verwijder ze daarna uit je shop.</strong></p>
  <p class="mb-0">Raadpleeg de helppagina's of het controlepaneel van je hosting (bijvoorbeeld phpMyAdmin, cPanel of Plesk) om handmatig een back-up te maken of regelmatige automatische back-ups in te stellen.</p>
</div>
EOT;

const GET_HELP_LINK = 'https://phoenixcart.org/phoenixcartwiki/index.php?title=Database_Backup';