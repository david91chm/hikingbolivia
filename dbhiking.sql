-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-08-2022 a las 02:36:23
-- Versión del servidor: 10.4.21-MariaDB
-- Versión de PHP: 7.4.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `dbhiking`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cms_block`
--

CREATE TABLE `cms_block` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `content` text NOT NULL,
  `language` char(2) NOT NULL,
  `blockId` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cms_category`
--

CREATE TABLE `cms_category` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `url` varchar(150) NOT NULL,
  `translations` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `categoryId` int(11) DEFAULT NULL,
  `sorterAt` int(11) DEFAULT NULL,
  `visible` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cms_config_website`
--

CREATE TABLE `cms_config_website` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `domain` varchar(150) DEFAULT NULL,
  `logo` varchar(100) NOT NULL,
  `favicon` varchar(100) NOT NULL,
  `watermark` varchar(100) DEFAULT NULL,
  `translations` text DEFAULT NULL,
  `active` int(1) DEFAULT NULL,
  `pathFiles` varchar(30) DEFAULT NULL,
  `extraAttr` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cms_menu`
--

CREATE TABLE `cms_menu` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `typeLink` varchar(15) NOT NULL COMMENT 'estatico, categoria, pagina, enlace externa',
  `linkUrl` varchar(100) DEFAULT NULL,
  `target` varchar(15) NOT NULL,
  `menuId` int(11) DEFAULT NULL,
  `sorterAt` int(11) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT NULL,
  `translations` text DEFAULT 'es',
  `extraAttr` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cms_package`
--

CREATE TABLE `cms_package` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `url` varchar(250) DEFAULT NULL,
  `description` text NOT NULL,
  `keywords` text DEFAULT NULL,
  `robots` varchar(50) DEFAULT NULL,
  `language` char(2) DEFAULT 'es',
  `author` int(11) DEFAULT NULL,
  `publish` int(1) DEFAULT NULL,
  `createAt` datetime NOT NULL,
  `updateAt` datetime DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `categoryId` int(11) NOT NULL,
  `sorterAt` int(11) DEFAULT NULL,
  `promotions` text DEFAULT NULL,
  `gps` text DEFAULT NULL,
  `packageId` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cms_package_content`
--

CREATE TABLE `cms_package_content` (
  `id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `content` longtext NOT NULL,
  `attrData` text DEFAULT NULL,
  `language` char(2) DEFAULT 'es',
  `packageId` int(11) DEFAULT NULL,
  `sorterAt` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cms_page`
--

CREATE TABLE `cms_page` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `url` varchar(250) DEFAULT NULL,
  `description` text NOT NULL,
  `keywords` text DEFAULT NULL,
  `robots` varchar(50) DEFAULT NULL,
  `layoutPage` varchar(50) DEFAULT NULL,
  `language` text DEFAULT '\'es\'',
  `author` int(11) DEFAULT NULL,
  `publish` int(1) DEFAULT NULL,
  `createAt` datetime NOT NULL,
  `updateAt` int(11) DEFAULT NULL,
  `pageId` int(11) DEFAULT NULL,
  `sorterAt` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cms_page_content`
--

CREATE TABLE `cms_page_content` (
  `id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `content` longtext NOT NULL,
  `attrData` text DEFAULT NULL,
  `language` char(2) DEFAULT 'es',
  `pageId` int(11) NOT NULL,
  `sorterAt` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cms_plugin`
--

CREATE TABLE `cms_plugin` (
  `id` bigint(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `js` varchar(150) NOT NULL,
  `css` varchar(150) NOT NULL,
  `others` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cms_slider`
--

CREATE TABLE `cms_slider` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `fileName` varchar(100) NOT NULL,
  `caption` text DEFAULT NULL,
  `linkUrl` varchar(200) DEFAULT NULL,
  `translations` text DEFAULT NULL,
  `typeContent` varchar(20) DEFAULT NULL COMMENT 'inicio, paquete, page',
  `contentId` int(11) DEFAULT NULL,
  `sorterAt` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `cms_slider`
--

INSERT INTO `cms_slider` (`id`, `title`, `fileName`, `caption`, `linkUrl`, `translations`, `typeContent`, `contentId`, `sorterAt`) VALUES
(5, '', '20220819180547_banner-2.jpg', '', '', NULL, 'homePage', NULL, NULL),
(6, '', '20220819180600_banner-1.jpg', '', '', NULL, 'homePage', NULL, NULL),
(7, '', '20220819180609_banner-3.jpg', '', '', NULL, 'homePage', NULL, NULL),
(8, '', '20220820020320_banner promo 3.png', '', '', NULL, 'homePage', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `place_cities`
--

CREATE TABLE `place_cities` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `stateId` bigint(20) NOT NULL,
  `countryId` bigint(20) NOT NULL,
  `flag` tinyint(1) NOT NULL DEFAULT 1,
  `position` varchar(255) DEFAULT NULL,
  `coords` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `place_countries`
--

CREATE TABLE `place_countries` (
  `id` bigint(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `iso3` char(3) DEFAULT NULL,
  `iso2` char(2) DEFAULT NULL,
  `countryCode` int(3) DEFAULT NULL,
  `phoneCode` varchar(20) DEFAULT NULL,
  `capital` varchar(100) DEFAULT NULL,
  `currency` varchar(15) DEFAULT NULL,
  `flag` tinyint(1) NOT NULL DEFAULT 1,
  `position` varchar(255) DEFAULT NULL,
  `coords` text DEFAULT NULL,
  `translations` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `place_states`
--

CREATE TABLE `place_states` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `countryId` bigint(20) NOT NULL,
  `position` varchar(255) DEFAULT NULL,
  `coords` text DEFAULT NULL,
  `abrev` varchar(3) DEFAULT NULL,
  `flag` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `auth_key` varchar(32) COLLATE utf8_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `password_reset_token` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT 10,
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  `verification_token` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `usr_account`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `usr_account` (
`id` bigint(20)
,`username` varchar(255)
,`email` varchar(255)
,`status` smallint(6)
,`createdAt` int(11)
,`updatedAt` int(11)
,`access_token` varchar(150)
,`profileId` bigint(20)
,`loginData` longtext
,`idp` bigint(20)
,`name` varchar(250)
,`firstName` varchar(150)
,`lastName` varchar(150)
,`cellPhone` int(11)
,`picture` varchar(250)
,`docId` varchar(45)
,`address` varchar(250)
,`city` bigint(20)
,`gender` varchar(1)
,`email2` varchar(100)
);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usr_permission`
--

CREATE TABLE `usr_permission` (
  `id` bigint(20) NOT NULL,
  `profileId` bigint(20) NOT NULL,
  `processId` bigint(20) NOT NULL,
  `sort` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usr_person`
--

CREATE TABLE `usr_person` (
  `id` bigint(20) NOT NULL,
  `name` varchar(250) NOT NULL,
  `firstName` varchar(150) NOT NULL,
  `lastName` varchar(150) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` int(11) DEFAULT NULL,
  `cellPhone` int(11) DEFAULT NULL,
  `picture` varchar(250) DEFAULT NULL,
  `docId` varchar(45) DEFAULT NULL,
  `address` varchar(250) DEFAULT NULL,
  `city` bigint(20) DEFAULT NULL,
  `gender` varchar(1) DEFAULT NULL,
  `birthDate` date DEFAULT NULL,
  `nationality` varchar(50) DEFAULT NULL,
  `userId` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usr_process`
--

CREATE TABLE `usr_process` (
  `id` bigint(20) NOT NULL,
  `route` varchar(30) DEFAULT NULL,
  `description` varchar(250) DEFAULT NULL,
  `module` varchar(30) DEFAULT NULL,
  `controller` varchar(250) NOT NULL,
  `action` varchar(30) NOT NULL,
  `typeAccess` int(1) NOT NULL,
  `public` int(1) DEFAULT NULL,
  `sort` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usr_profile`
--

CREATE TABLE `usr_profile` (
  `id` bigint(20) NOT NULL,
  `profileName` varchar(50) NOT NULL,
  `description` varchar(150) NOT NULL,
  `orden` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `usr_profile`
--

INSERT INTO `usr_profile` (`id`, `profileName`, `description`, `orden`) VALUES
(1, 'Administrador', 'Administrador del Sistema', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usr_users`
--

CREATE TABLE `usr_users` (
  `id` bigint(20) NOT NULL,
  `username` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `auth_key` varchar(32) COLLATE utf8_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `password_reset_token` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT 10,
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  `verification_token` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `access_token` varchar(150) COLLATE utf8_unicode_ci DEFAULT NULL,
  `profileId` bigint(20) NOT NULL,
  `loginData` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`loginData`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Volcado de datos para la tabla `usr_users`
--

INSERT INTO `usr_users` (`id`, `username`, `auth_key`, `password_hash`, `password_reset_token`, `email`, `status`, `created_at`, `updated_at`, `verification_token`, `access_token`, `profileId`, `loginData`) VALUES
(2, 'admin', '8FSXBCpzxod51chRRIxsxvhKdITwYPQz', '$2y$13$w8736CHi6vRJbGaJQZdXb.yV.T4etwUYPGPK.Je/4Csd7E2H5u6my', NULL, 'admin@myapp.com', 1, 1599676616, 1626758439, '1Wl_EM49WHlKuii1FjwY7YtmcWqcf_lG_1599676616', NULL, 1, NULL);

-- --------------------------------------------------------

--
-- Estructura para la vista `usr_account`
--
DROP TABLE IF EXISTS `usr_account`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `usr_account`  AS SELECT `u`.`id` AS `id`, `u`.`username` AS `username`, `u`.`email` AS `email`, `u`.`status` AS `status`, `u`.`created_at` AS `createdAt`, `u`.`updated_at` AS `updatedAt`, `u`.`access_token` AS `access_token`, `u`.`profileId` AS `profileId`, `u`.`loginData` AS `loginData`, `p`.`id` AS `idp`, `p`.`name` AS `name`, `p`.`firstName` AS `firstName`, `p`.`lastName` AS `lastName`, `p`.`cellPhone` AS `cellPhone`, `p`.`picture` AS `picture`, `p`.`docId` AS `docId`, `p`.`address` AS `address`, `p`.`city` AS `city`, `p`.`gender` AS `gender`, `p`.`email` AS `email2` FROM (`usr_users` `u` left join `usr_person` `p` on(`p`.`userId` = `u`.`id`)) ORDER BY `u`.`id` ASC ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cms_block`
--
ALTER TABLE `cms_block`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cms_category`
--
ALTER TABLE `cms_category`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cms_config_website`
--
ALTER TABLE `cms_config_website`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cms_menu`
--
ALTER TABLE `cms_menu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menuyId` (`menuId`);

--
-- Indices de la tabla `cms_package`
--
ALTER TABLE `cms_package`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoryId` (`categoryId`),
  ADD KEY `packageId` (`packageId`);

--
-- Indices de la tabla `cms_package_content`
--
ALTER TABLE `cms_package_content`
  ADD PRIMARY KEY (`id`),
  ADD KEY `packageId` (`packageId`);

--
-- Indices de la tabla `cms_page`
--
ALTER TABLE `cms_page`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pageId` (`pageId`);

--
-- Indices de la tabla `cms_page_content`
--
ALTER TABLE `cms_page_content`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pageId` (`pageId`);

--
-- Indices de la tabla `cms_plugin`
--
ALTER TABLE `cms_plugin`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cms_slider`
--
ALTER TABLE `cms_slider`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `place_cities`
--
ALTER TABLE `place_cities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `countryId` (`countryId`),
  ADD KEY `stateId` (`stateId`);

--
-- Indices de la tabla `place_countries`
--
ALTER TABLE `place_countries`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `place_states`
--
ALTER TABLE `place_states`
  ADD PRIMARY KEY (`id`),
  ADD KEY `countryId` (`countryId`);

--
-- Indices de la tabla `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `password_reset_token` (`password_reset_token`);

--
-- Indices de la tabla `usr_permission`
--
ALTER TABLE `usr_permission`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tipouser_id` (`profileId`),
  ADD KEY `proceso_id` (`processId`);

--
-- Indices de la tabla `usr_person`
--
ALTER TABLE `usr_person`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userId` (`userId`);

--
-- Indices de la tabla `usr_process`
--
ALTER TABLE `usr_process`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usr_profile`
--
ALTER TABLE `usr_profile`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `profile` (`profileName`);

--
-- Indices de la tabla `usr_users`
--
ALTER TABLE `usr_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profileId` (`profileId`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cms_block`
--
ALTER TABLE `cms_block`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cms_category`
--
ALTER TABLE `cms_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cms_config_website`
--
ALTER TABLE `cms_config_website`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cms_menu`
--
ALTER TABLE `cms_menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cms_package`
--
ALTER TABLE `cms_package`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cms_package_content`
--
ALTER TABLE `cms_package_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cms_page`
--
ALTER TABLE `cms_page`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cms_page_content`
--
ALTER TABLE `cms_page_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cms_plugin`
--
ALTER TABLE `cms_plugin`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cms_slider`
--
ALTER TABLE `cms_slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `place_cities`
--
ALTER TABLE `place_cities`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `place_countries`
--
ALTER TABLE `place_countries`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `place_states`
--
ALTER TABLE `place_states`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usr_permission`
--
ALTER TABLE `usr_permission`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usr_person`
--
ALTER TABLE `usr_person`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usr_process`
--
ALTER TABLE `usr_process`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usr_profile`
--
ALTER TABLE `usr_profile`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usr_users`
--
ALTER TABLE `usr_users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `cms_menu`
--
ALTER TABLE `cms_menu`
  ADD CONSTRAINT `cms_menu_ibfk_1` FOREIGN KEY (`menuId`) REFERENCES `cms_menu` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `cms_package`
--
ALTER TABLE `cms_package`
  ADD CONSTRAINT `cms_package_ibfk_1` FOREIGN KEY (`categoryId`) REFERENCES `cms_category` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cms_package_ibfk_2` FOREIGN KEY (`packageId`) REFERENCES `cms_package` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `cms_package_content`
--
ALTER TABLE `cms_package_content`
  ADD CONSTRAINT `cms_package_content_ibfk_1` FOREIGN KEY (`packageId`) REFERENCES `cms_package` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `cms_page`
--
ALTER TABLE `cms_page`
  ADD CONSTRAINT `cms_page_ibfk_1` FOREIGN KEY (`pageId`) REFERENCES `cms_page` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `cms_page_content`
--
ALTER TABLE `cms_page_content`
  ADD CONSTRAINT `cms_page_content_ibfk_1` FOREIGN KEY (`pageId`) REFERENCES `cms_page` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `place_cities`
--
ALTER TABLE `place_cities`
  ADD CONSTRAINT `place_cities_ibfk_1` FOREIGN KEY (`countryId`) REFERENCES `place_countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `place_cities_ibfk_2` FOREIGN KEY (`stateId`) REFERENCES `place_states` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `place_states`
--
ALTER TABLE `place_states`
  ADD CONSTRAINT `place_states_ibfk_1` FOREIGN KEY (`countryId`) REFERENCES `place_countries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `usr_permission`
--
ALTER TABLE `usr_permission`
  ADD CONSTRAINT `usr_tiene_permiso_ibfk_1` FOREIGN KEY (`profileId`) REFERENCES `usr_profile` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `usr_tiene_permiso_ibfk_2` FOREIGN KEY (`processId`) REFERENCES `usr_process` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `usr_person`
--
ALTER TABLE `usr_person`
  ADD CONSTRAINT `usr_person_ibfk_1` FOREIGN KEY (`userId`) REFERENCES `usr_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `usr_users`
--
ALTER TABLE `usr_users`
  ADD CONSTRAINT `usr_users_ibfk_1` FOREIGN KEY (`profileId`) REFERENCES `usr_profile` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
