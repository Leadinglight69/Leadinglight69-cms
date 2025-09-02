-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Erstellungszeit: 08. Feb 2024 um 11:15
-- Server-Version: 5.7.39
-- PHP-Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Datenbank: `temp`
--

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `sex` int(1) NOT NULL,
  `firstname` varchar(250) NOT NULL DEFAULT '',
  `lastname` varchar(250) NOT NULL DEFAULT '',
  `company` varchar(250) NOT NULL DEFAULT '',
  `zip` varchar(250) NOT NULL DEFAULT '',
  `city` varchar(250) NOT NULL DEFAULT '',
  `country` varchar(250) NOT NULL DEFAULT '',
  `email` varchar(250) NOT NULL DEFAULT '',
  `tel` varchar(250) NOT NULL DEFAULT '',
  `message` text NOT NULL,
  `dsgvo` varchar(10) NOT NULL DEFAULT '',
  `updatetime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `ip` varchar(60) NOT NULL DEFAULT '',
  `sendto` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `contact`
--

INSERT INTO `contact` (`id`, `sex`, `firstname`, `lastname`, `company`, `zip`, `city`, `country`, `email`, `tel`, `message`, `dsgvo`, `updatetime`, `ip`, `sendto`) VALUES
(32, 3, 'Test3', 'Test3', 'Test3', '4444', 'Test3', 'Österreich', 'wolfgang@mundigler.at', '43534535', 'Test3', 'ok', '2023-03-13 09:40:11', '', 'wolfgang@mundigler.at'),
(33, 2, 'Test', 'Test', '', '1234', 'Test', 'Österreich', 'wolfgang@mundigler.at', '', 'Test', 'ok', '2023-08-23 16:35:00', '127.0.0.1', 'wolfgang@mundigler.at'),
(34, 2, 'Test5', 'Test5', '', '232332', 'Test5', 'Österreich', 'wolfgang@mundigler.at', '000', 'Test5', 'ok', '2023-08-23 16:39:01', '127.0.0.1', 'wolfgang@mundigler.at');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `country`
--

CREATE TABLE `country` (
  `id` int(11) NOT NULL,
  `value` varchar(60) NOT NULL DEFAULT '',
  `text` varchar(250) NOT NULL DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `fields`
--

CREATE TABLE `fields` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL DEFAULT '',
  `class` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `pos` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `fields`
--

INSERT INTO `fields` (`id`, `title`, `class`, `type`, `value`, `pos`) VALUES
(1, 'Input Feld (Form)', 'np_snippet_form', 'input', '', 1),
(2, 'URL Input Feld (Form)', 'np_snippet_form', 'url_optimized_input', '', 2),
(3, 'URL Text (Output)', 'np_snippet_form', 'urlencode', '', 9),
(7, 'Bild URL (Output)', 'np_snippet_form', 'pictureUrl', '', 18),
(5, 'Bild Upload (Form)', 'np_snippet_form', 'pictureupload', '', 3),
(6, 'Bild Tag (Output)', 'np_snippet_form', 'picture', '', 16),
(8, 'Responsive Bild Tag (Output)', 'np_snippet_widget', 'responsivePicture', '', 17),
(9, 'WYIWYG Editor (Form)', 'np_snippet_widget', 'wysiwyg', '', 5),
(10, 'Plain Text (Output)', 'np_snippet_widget', 'text', '', 7),
(11, 'HTML Entities Decode (Output)', 'np_snippet_widget', 'htmlEntitiesDecode', '', 8),
(12, 'Text Area (Form)', 'np_snippet_widget', 'textarea', '', 6),
(13, 'Datei Upload (Form)', 'np_snippet_form', 'upload', '20', 4);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `file`
--

CREATE TABLE `file` (
  `id` int(11) NOT NULL,
  `file` varchar(250) NOT NULL DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `file`
--

INSERT INTO `file` (`id`, `file`) VALUES
(18, 'Wunschliste-TV-Möbel-Wohnwand.pdf'),
(20, 'Moodboard-TV-Wohnwand.pdf');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `gender`
--

CREATE TABLE `gender` (
  `id` int(11) NOT NULL,
  `value` varchar(250) NOT NULL DEFAULT '',
  `de` varchar(250) NOT NULL DEFAULT '',
  `en` varchar(250) NOT NULL DEFAULT '',
  `name` varchar(250) NOT NULL DEFAULT '',
  `sendto` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `gender`
--

INSERT INTO `gender` (`id`, `value`, `de`, `en`, `name`, `sendto`) VALUES
(3, '3', 'Herr', '@@Male', '@@Mr.', ''),
(2, '2', 'Frau', '@@Female', '@@Ms.', ''),
(1, '', 'Bitte w&auml;hlen *', '@@Please choose', '@@Please choose', ''),
(4, '4', 'Divers', '', '', '');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `img`
--

CREATE TABLE `img` (
  `id` int(11) NOT NULL,
  `titel` varchar(60) NOT NULL DEFAULT '',
  `picture` varchar(250) NOT NULL DEFAULT '',
  `shortcode` varchar(255) NOT NULL DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `img`
--

INSERT INTO `img` (`id`, `titel`, `picture`, `shortcode`) VALUES
(48, '', '1677769946_Werkbank-bei-der-Arbeit.jpg', ''),
(45, '', '1677154511_Modern-Design.jpg', ''),
(46, '', '1677154522_Modern-Klassisch.jpg', ''),
(47, '', '1677154529_Naturell-Skandi.jpg', ''),
(35, '', '1671018440_Maly-Philosophie-Desktop.jpg', ''),
(36, '', '1674650247_Werkbank-Sujet.jpg', ''),
(37, '', '1674651956_Werkbank-Sujet-Mobile.jpg', ''),
(38, '', '1676452362_Werkbank-Vorteile.jpg', ''),
(39, '', '1676452467_Werkbank-Vorteile-Mobile.jpg', ''),
(40, '', '1676458310_Werkbank-Lower-Cost.jpg', ''),
(41, '', '1676469532_Mehr-Zeit.jpg', ''),
(42, '', '1677144492_Kundenfeedback.jpg', ''),
(43, '', '1677144838_Kundenfeedback-Mobile.jpg', ''),
(44, '', '1677154501_Landhaus.jpg', ''),
(49, '', '1677770152_Werkbank-bei-der-Arbeit-Mobile.jpg', ''),
(50, '', '1677839153_Mehr-Ressourcen.jpg', ''),
(51, '', '1677839208_Mehr-Ertrag.jpg', ''),
(52, '', '1678265061_Kundenfeedback-Mobile.jpg', ''),
(55, '', '1679405696_Oberflächen-Galerie.jpg', ''),
(57, '', '1679499753_Moodboard-Schrank.jpg', ''),
(56, '', '1679405702_Details-Galerie.jpg', ''),
(58, '', '1679499779_Moodboard-Garderoben-Schrank.jpg', ''),
(59, '', '1679499800_Moodboard-Schuh-Schrank.jpg', ''),
(60, '', '1679499826_Moodboard-Stauraum-Schrank.jpg', ''),
(61, '', '1679499845_Moodboard-TV-Möbel-Wohnwand.jpg', ''),
(62, '', '1679499868_Moodboard-Sideboard.jpg', ''),
(63, '', '1679499891_Moodboard-Regal.jpg', ''),
(64, '', '1679499912_Moodboard-Bad.jpg', ''),
(65, '', '1679499931_Moodboard-Küche.jpg', ''),
(66, '', '1679500032_Moodboard-Schrank.jpg', ''),
(67, '', '1694442701_Ginerei-Sujet-2-Mobile.jpg', ''),
(68, '', '1694442767_Ginerei-Sujet-2.jpg', '');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `language`
--

CREATE TABLE `language` (
  `id` int(11) NOT NULL,
  `value` varchar(250) NOT NULL DEFAULT '',
  `en` varchar(250) NOT NULL DEFAULT '',
  `de` varchar(250) NOT NULL DEFAULT '',
  `main` int(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `language`
--

INSERT INTO `language` (`id`, `value`, `en`, `de`, `main`) VALUES
(1, 'de', 'DE', 'Deutsch', 2);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `passwords`
--

CREATE TABLE `passwords` (
  `id` int(11) NOT NULL,
  `email` varchar(250) NOT NULL DEFAULT '',
  `new_password` varchar(250) NOT NULL DEFAULT '',
  `typ` varchar(50) NOT NULL DEFAULT '',
  `updatetime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `hash` varchar(250) NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `rights`
--

CREATE TABLE `rights` (
  `id` int(11) NOT NULL,
  `name` varchar(250) NOT NULL DEFAULT '',
  `value` varchar(250) NOT NULL DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `rights`
--

INSERT INTO `rights` (`id`, `name`, `value`) VALUES
(2, '@@Benutzer', '2'),
(1, '@@Administrator', '1');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `rows_num`
--

CREATE TABLE `rows_num` (
  `id` int(11) NOT NULL,
  `value` varchar(250) NOT NULL DEFAULT '',
  `default` varchar(250) NOT NULL DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `rows_num`
--

INSERT INTO `rows_num` (`id`, `value`, `default`) VALUES
(2, '10', '10'),
(5, '50', '50'),
(10, '100', '100'),
(15, '1000', '1000'),
(1, '2', '2');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `sendto`
--

CREATE TABLE `sendto` (
  `id` int(11) NOT NULL,
  `value` varchar(250) NOT NULL DEFAULT '',
  `name` varchar(250) NOT NULL DEFAULT '',
  `subject` varchar(250) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `sendto`
--

INSERT INTO `sendto` (`id`, `value`, `name`, `subject`) VALUES
(2, 'wolfgang@mundigler.at', 'Allgemeine Anfrage', 'Allgemeine Anfrage'),
(1, '', 'Bitte wählen Sie aus folgenden Optionen einen passenden Betreff aus *', 'Bitte wählen Sie aus folgenden Optionen einen passenden Betreff aus *'),
(3, 'wolfgang@mundigler.at', 'Support Anfrage', 'Support Anfrage');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `spam_protect`
--

CREATE TABLE `spam_protect` (
  `id` int(11) NOT NULL,
  `ip` varchar(60) NOT NULL DEFAULT '',
  `keyline` varchar(250) NOT NULL DEFAULT '',
  `updatetime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `count` int(1) NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `spam_protect`
--

INSERT INTO `spam_protect` (`id`, `ip`, `keyline`, `updatetime`, `count`) VALUES
(327, '127.0.0.1', '', '2023-03-13 08:40:11', 3),
(326, '127.0.0.1', '', '2023-03-07 17:10:40', 3),
(328, '127.0.0.1', '', '2023-08-23 14:39:01', 2);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `template`
--

CREATE TABLE `template` (
  `id` int(11) NOT NULL,
  `file` varchar(255) NOT NULL DEFAULT '',
  `lang` varchar(2) NOT NULL,
  `meta_lang` varchar(5) NOT NULL,
  `grid_template` int(1) DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `template`
--

INSERT INTO `template` (`id`, `file`, `lang`, `meta_lang`, `grid_template`) VALUES
(9, 'grid-de.html', 'de', 'de-AT', 1),
(12, 'login.html', 'de', 'all', 0),
(13, 'footer.html', 'de', 'de', 0),
(14, 'landingpage.html', 'de', 'de', 1),
(15, 'redirect.html', 'de', 'de-AT', 1),
(16, 'new_password_msg.html', 'de', 'de', 0),
(17, 'form.html', 'de', 'Formu', 0),
(18, 'form_mail.html', 'de', 'de', 0),
(19, 'form_user_mail.html', 'de', 'de', 0);

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `translation`
--

CREATE TABLE `translation` (
  `id` int(11) NOT NULL,
  `description` text NOT NULL,
  `prefix` text NOT NULL,
  `frontend` int(1) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `translation_table`
--

CREATE TABLE `translation_table` (
  `id` int(11) NOT NULL,
  `searchtext` text NOT NULL,
  `replacetext` text NOT NULL,
  `language` varchar(2) NOT NULL DEFAULT '',
  `id_translation` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `rights` int(11) DEFAULT NULL,
  `user_group` int(11) NOT NULL,
  `nickname` varchar(250) NOT NULL DEFAULT '',
  `password` varchar(250) NOT NULL DEFAULT '',
  `firstname` varchar(250) NOT NULL DEFAULT '',
  `lastname` varchar(250) NOT NULL DEFAULT '',
  `company` varchar(250) NOT NULL DEFAULT '',
  `email` varchar(250) NOT NULL DEFAULT '',
  `phone` varchar(250) NOT NULL DEFAULT '',
  `street` varchar(250) NOT NULL DEFAULT '',
  `city` varchar(250) NOT NULL DEFAULT '',
  `zip` varchar(250) NOT NULL DEFAULT '',
  `country` varchar(250) NOT NULL DEFAULT '',
  `gender` varchar(250) DEFAULT NULL,
  `photo` varchar(250) NOT NULL DEFAULT '',
  `description` text NOT NULL,
  `userlanguage` varchar(2) NOT NULL DEFAULT '',
  `academic` varchar(250) NOT NULL DEFAULT '',
  `loginfails` int(11) NOT NULL DEFAULT '0',
  `lastfail` datetime DEFAULT NULL,
  `confirm_id` varchar(250) NOT NULL DEFAULT '',
  `confirm_password` varchar(250) NOT NULL DEFAULT '',
  `email_password` varchar(250) NOT NULL DEFAULT '',
  `email_link` varchar(255) NOT NULL DEFAULT '',
  `url` varchar(250) NOT NULL,
  `parent_id` varchar(250) NOT NULL DEFAULT '',
  `customer_no` varchar(250) NOT NULL DEFAULT '',
  `salutation` varchar(250) NOT NULL DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `user`
--

INSERT INTO `user` (`id`, `rights`, `user_group`, `nickname`, `password`, `firstname`, `lastname`, `company`, `email`, `phone`, `street`, `city`, `zip`, `country`, `gender`, `photo`, `description`, `userlanguage`, `academic`, `loginfails`, `lastfail`, `confirm_id`, `confirm_password`, `email_password`, `email_link`, `url`, `parent_id`, `customer_no`, `salutation`) VALUES
(1, 1, 1, 'admin', '52d17a6c769f1f43e22bab5a5d427e13', '', '', '', 'admin@admin.com', '', '', '', '', '', '', 'default.jpg', '&lt;h1&gt;&lt;i&gt;&lt;strong&gt;ggg sdfsdfsdf sdfsdfsdf &lt;/strong&gt;&lt;/i&gt;&lt;a href=&quot;https://www.golf-drachenwand.loc/web/admin/index.php#&quot;&gt;&lt;i&gt;&lt;strong&gt;sdf&lt;/strong&gt;&lt;/i&gt;&lt;/a&gt;&lt;i&gt;&lt;strong&gt; sdf&amp;nbsp;&lt;/strong&gt;&lt;/i&gt;&lt;/h1&gt;&lt;blockquote&gt;&lt;p&gt;sdfsdfsdf&lt;/p&gt;&lt;figure class=&quot;table&quot;&gt;&lt;table&gt;&lt;tbody&gt;&lt;tr&gt;&lt;td&gt;sadasd&lt;/td&gt;&lt;td&gt;asdasd&lt;/td&gt;&lt;td&gt;asd&lt;/td&gt;&lt;td&gt;asdasdasd&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;/tr&gt;&lt;tr&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;td&gt;&amp;nbsp;&lt;/td&gt;&lt;/tr&gt;&lt;/tbody&gt;&lt;/table&gt;&lt;/figure&gt;&lt;p&gt;&amp;nbsp;&lt;/p&gt;&lt;/blockquote&gt;', 'de', '555', 0, '2000-00-00 00:00:00', '', '', '', '', '', '', '', ''),
(11, 1, 2, 'kunde', '008a72000fe5b3e9633dd19cc589fb75', '', '', '', 'kunde@kunde.com', '', '', '', '', '', '', 'default.jpg', '', 'de', '', 0, '2000-00-00 00:00:00', '', '', '', '', '', '', '', ''),
(12, 2, 2, 'frontend', '907a411ef644364fad407dda6034a635', 'Max', 'Mustermann', 'Tischlerei Huber', 'frontend@frontend.com', '', '', '', '', '', '', '1694509713_ginerei-favicon.jpg', '', 'de', '', 0, '2000-00-00 00:00:00', '', '', '', '', 'tischlerei-huber', '', '', '');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `user_group`
--

CREATE TABLE `user_group` (
  `id` int(11) NOT NULL,
  `name` varchar(250) NOT NULL DEFAULT '',
  `login_mid` varchar(250) NOT NULL DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `user_group`
--

INSERT INTO `user_group` (`id`, `name`, `login_mid`) VALUES
(1, 'Agentur', ''),
(2, 'Kunde', ''),
(3, 'Frontend', '');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `website`
--

CREATE TABLE `website` (
  `id` int(11) NOT NULL,
  `template` int(11) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '0',
  `lang` varchar(2) NOT NULL DEFAULT '',
  `url` varchar(250) NOT NULL DEFAULT '',
  `file` varchar(60) NOT NULL DEFAULT '',
  `titel` varchar(70) NOT NULL DEFAULT '',
  `description` varchar(170) NOT NULL DEFAULT '',
  `picture` varchar(250) NOT NULL DEFAULT '',
  `keywords` text NOT NULL,
  `http_response_code` smallint(3) NOT NULL,
  `redirect` varchar(256) NOT NULL,
  `cssid` varchar(250) NOT NULL,
  `cache` varchar(3) NOT NULL DEFAULT 'yes',
  `css_chain` text,
  `js_chain` text
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `website`
--

INSERT INTO `website` (`id`, `template`, `active`, `lang`, `url`, `file`, `titel`, `description`, `picture`, `keywords`, `http_response_code`, `redirect`, `cssid`, `cache`, `css_chain`, `js_chain`) VALUES
(4, 9, 1, 'de', '/impressum', 'impressum.html', 'Impressum - werkbank.pro', 'Impressum der werkbank.pro in Grödig, Österreich. ´', '1673946624_share-werkbank.jpg', 'Impressum', 200, '', 'standard-header', 'yes', NULL, NULL),
(6, 9, 1, 'de', '/404', '404_de.html', 'Error 404', 'Diese Seite existiert leider nicht.', '1673946624_share-werkbank.jpg', '404', 404, '', 'standard-header', 'yes', NULL, NULL),
(7, 7, 1, 'en', '/en/404', '404_en.html', ' 404', 'Test', '1660642805_mundigler_sw.jpg', ' ', 404, '', '', 'yes', NULL, NULL),
(21, 9, 0, 'de', '/landhaus-galerie', 'landhaus-galerie.html', 'Landhaus Galerie - werkbank.pro', 'Detailreich und hochwertig, so überzeugt der Landhaus-Stil. Damit Ihre Entwürfe auch Wirklichkeit werden, bietet werkbank.pro jede Menge Know-how. ', '1673946624_share-werkbank.jpg', ' ', 200, '', 'standard-header', 'yes', 'global.css####widgets.css', NULL),
(18, 9, 0, 'de', '/kontakt-alt', 'kontakt.html', 'möbel. einfach. machen. – werkbank.pro', 'Noch heute Teil von werkbank werden und jede Menge Zeit sparen. Einen Termin buchen Sie ganz einfach hier!', 'default.jpg', ' Kontakt', 200, '', 'standard-header', 'no', NULL, NULL),
(20, 9, 0, 'de', '/modern-design-galerie', 'modern-design-galerie.html', 'Modern / Design Galerie - werkbank.pro', 'Auch moderne, minimalistische Möbel sind mit den Lösungen von werkbank.pro kein Problem. Kontaktieren Sie uns noch heute!', '1673946624_share-werkbank.jpg', ' ', 200, '', 'standard-header', 'yes', 'global.css####widgets.css', NULL),
(14, 9, 0, 'de', '/', 'home-werkbank.html', 'möbel. einfach. machen. – werkbank.pro', 'Koordinieren Sie schneller mehrere Projekte und sparen Sie Kosten dabei. werkbank.pro ist das neue Dienst- &amp; Leistungtool für Tischler, Schreiner und Inneneinrichter.', '1692783053_Ginerei-Sujet-1.jpg', 'tischlerei, möbel planen, möbel anfertigen lassen, tischler maßmöbel', 200, '', '', 'yes', 'accordion.css####site-home.css', 'accordion.js####site-home.js####tiny-swiper/index.js####tiny-swiper/modules/autoPlay.js####tiny-swiper/modules/navigation.js'),
(24, 9, 0, 'de', '/details-galerie', 'details-galerie.html', 'Details Galerie - werkbank.pro', 'Korrekt ausgeführte Details sorgen noch nach Jahren für Wohnkomfort und überzeugen Ihre Kunden von der Qualität Ihrer Arbeit.', '1692783053_Ginerei-Sujet-1.jpg', ' ', 200, '', 'standard-header', 'yes', 'glightbox.css####widgets.css', 'glightbox/glightbox.js'),
(26, 9, 0, 'de', '/datenschutz', 'datenschutz.html', 'Datenschutz - werkbank.pro', 'Informationen zu Datenschutzbestimmungen der werkbank.pro', '1673946624_share-werkbank.jpg', ' ', 200, '', 'standard-header', 'yes', NULL, NULL),
(27, 9, 0, 'de', '/kontakt', 'kontakt-formular.html', 'Kontakt - werkbank.pro', 'Noch heute Teil von werkbank werden und jede Menge Zeit sparen. Einen Termin buchen Sie ganz einfach hier!', 'default.jpg', 'Kontakt', 200, '', 'standard-header', 'no', 'form.css####global.css', 'site-contact.js');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `widget`
--

CREATE TABLE `widget` (
  `id` int(11) NOT NULL,
  `file` varchar(255) NOT NULL DEFAULT '',
  `lang` varchar(2) NOT NULL,
  `shortcode` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `sort` varchar(5) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `widget`
--

INSERT INTO `widget` (`id`, `file`, `lang`, `shortcode`, `name`, `sort`) VALUES
(16, 'galerie.html', 'de', 'galerie-details', 'Details Galerie', 'pasc');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `widget_content`
--

CREATE TABLE `widget_content` (
  `id` int(11) NOT NULL,
  `knot` int(11) NOT NULL,
  `position` int(11) NOT NULL,
  `big0` text,
  `big1` text,
  `big2` text,
  `big3` text,
  `big4` text,
  `small0` varchar(255) DEFAULT NULL,
  `small1` varchar(255) DEFAULT NULL,
  `small2` varchar(255) DEFAULT NULL,
  `small3` varchar(255) DEFAULT NULL,
  `small4` varchar(255) DEFAULT NULL,
  `time_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `hidden` varchar(10) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `widget_content`
--

INSERT INTO `widget_content` (`id`, `knot`, `position`, `big0`, `big1`, `big2`, `big3`, `big4`, `small0`, `small1`, `small2`, `small3`, `small4`, `time_date`, `hidden`) VALUES
(170, 16, 3, '1694443001_Ginerei-Sujet-2.jpg', NULL, NULL, NULL, NULL, 'C Text', NULL, NULL, NULL, NULL, '2023-09-12 12:17:22', 'Nein'),
(73, 16, 1, '1692789696_Ginerei-Sujet-2.jpg', '', '', '', '', 'A Text', '', '', '', 'asdasdasda', '2023-09-13 12:17:22', 'Ja'),
(168, 16, 2, '1692790651_Ginerei-Sujet-2.jpg', NULL, NULL, NULL, NULL, 'B Text', NULL, NULL, NULL, '1692790651_Ginerei-Sujet-2.jpg', '2023-09-14 12:17:22', 'Ja'),
(171, 16, 4, '1694607466_Ginerei-Sujet-2.jpg', NULL, NULL, NULL, NULL, 'D Text', NULL, NULL, NULL, NULL, '2023-09-19 12:17:46', 'Nein'),
(172, 16, 5, '1694610729_Ginerei-Sujet-2.jpg', NULL, NULL, NULL, NULL, 'rete', NULL, NULL, NULL, NULL, '2023-09-07 22:00:00', 'Nein'),
(173, 16, 6, '1694611520_Ginerei-Sujet-1.jpg', NULL, NULL, NULL, NULL, 'fds', NULL, NULL, NULL, NULL, '2023-09-07 10:12:00', 'Nein');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `widget_maker`
--

CREATE TABLE `widget_maker` (
  `id` int(11) NOT NULL,
  `knot` int(11) NOT NULL,
  `shortcode` varchar(255) DEFAULT NULL,
  `position` int(11) DEFAULT NULL,
  `field_type_backend` varchar(255) DEFAULT NULL,
  `field_type_frontend` varchar(255) DEFAULT NULL,
  `list_type_backend` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `required` int(1) DEFAULT NULL,
  `db_field` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `widget_maker`
--

INSERT INTO `widget_maker` (`id`, `knot`, `shortcode`, `position`, `field_type_backend`, `field_type_frontend`, `list_type_backend`, `title`, `required`, `db_field`) VALUES
(33, 16, 'picture', 2, '5', '8', '6', 'Bild *', 1, 'big0'),
(37, 16, 'name', 1, '1', '10', '10', 'Name', 1, 'small0');

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `yesno`
--

CREATE TABLE `yesno` (
  `id` int(11) NOT NULL,
  `value` varchar(250) NOT NULL DEFAULT '',
  `de` varchar(250) NOT NULL DEFAULT '',
  `en` varchar(250) NOT NULL DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Daten für Tabelle `yesno`
--

INSERT INTO `yesno` (`id`, `value`, `de`, `en`) VALUES
(1, '1', '@@Ja', '@@Yes'),
(2, '2', '@@Nein', '@@No');

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `country`
--
ALTER TABLE `country`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `fields`
--
ALTER TABLE `fields`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `file`
--
ALTER TABLE `file`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `gender`
--
ALTER TABLE `gender`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `img`
--
ALTER TABLE `img`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `language`
--
ALTER TABLE `language`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `passwords`
--
ALTER TABLE `passwords`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `rights`
--
ALTER TABLE `rights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `name` (`name`);

--
-- Indizes für die Tabelle `rows_num`
--
ALTER TABLE `rows_num`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `sendto`
--
ALTER TABLE `sendto`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `spam_protect`
--
ALTER TABLE `spam_protect`
  ADD PRIMARY KEY (`id`),
  ADD KEY `timestamp` (`updatetime`),
  ADD KEY `ip` (`ip`),
  ADD KEY `key` (`keyline`);

--
-- Indizes für die Tabelle `template`
--
ALTER TABLE `template`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `translation`
--
ALTER TABLE `translation`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `translation_table`
--
ALTER TABLE `translation_table`
  ADD PRIMARY KEY (`id`),
  ADD KEY `language` (`language`);

--
-- Indizes für die Tabelle `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nickname` (`nickname`),
  ADD KEY `parent_id` (`parent_id`);
ALTER TABLE `user` ADD FULLTEXT KEY `description` (`description`);

--
-- Indizes für die Tabelle `user_group`
--
ALTER TABLE `user_group`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `website`
--
ALTER TABLE `website`
  ADD PRIMARY KEY (`id`),
  ADD KEY `language` (`lang`),
  ADD KEY `active` (`active`),
  ADD KEY `url` (`url`);

--
-- Indizes für die Tabelle `widget`
--
ALTER TABLE `widget`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `widget_content`
--
ALTER TABLE `widget_content`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `widget_maker`
--
ALTER TABLE `widget_maker`
  ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `yesno`
--
ALTER TABLE `yesno`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT für Tabelle `country`
--
ALTER TABLE `country`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `fields`
--
ALTER TABLE `fields`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT für Tabelle `file`
--
ALTER TABLE `file`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT für Tabelle `gender`
--
ALTER TABLE `gender`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT für Tabelle `img`
--
ALTER TABLE `img`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT für Tabelle `language`
--
ALTER TABLE `language`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT für Tabelle `passwords`
--
ALTER TABLE `passwords`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT für Tabelle `rights`
--
ALTER TABLE `rights`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT für Tabelle `rows_num`
--
ALTER TABLE `rows_num`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT für Tabelle `sendto`
--
ALTER TABLE `sendto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT für Tabelle `spam_protect`
--
ALTER TABLE `spam_protect`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=329;

--
-- AUTO_INCREMENT für Tabelle `template`
--
ALTER TABLE `template`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT für Tabelle `translation`
--
ALTER TABLE `translation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `translation_table`
--
ALTER TABLE `translation_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT für Tabelle `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT für Tabelle `user_group`
--
ALTER TABLE `user_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT für Tabelle `website`
--
ALTER TABLE `website`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT für Tabelle `widget`
--
ALTER TABLE `widget`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT für Tabelle `widget_content`
--
ALTER TABLE `widget_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=174;

--
-- AUTO_INCREMENT für Tabelle `widget_maker`
--
ALTER TABLE `widget_maker`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT für Tabelle `yesno`
--
ALTER TABLE `yesno`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
