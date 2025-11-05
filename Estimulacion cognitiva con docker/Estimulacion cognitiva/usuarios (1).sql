-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-09-2025 a las 02:59:17
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `registro`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `repetir_clave` varchar(64) NOT NULL,
  `tarjeta_identidad` varchar(20) NOT NULL,
  `celular` varchar(15) NOT NULL,
  `acudiente` varchar(100) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `clave` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `usuario`, `repetir_clave`, `tarjeta_identidad`, `celular`, `acudiente`, `fecha_nacimiento`, `fecha_registro`, `clave`) VALUES
(1, 'Pedro González', 'pedro.dgonzalez', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', '5522356534', '3005000077', 'Federico González', '2025-12-31', '2025-08-12 03:08:54', 'a665a45920422f9d417e'),
(2, 'Daniel', 'danil', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', '163637384844898', '53747448959', 'Martha', '2025-08-01', '2025-08-12 21:10:31', '8d969eef6ecad3c29a3a'),
(3, 'mariana', 'mari', '8e2ceecbcb5c7a306792a3104b9b249f16e36d70da1ed02c7ba948690a0819b3', '535337747', '4647778585', 'martha', '2025-08-07', '2025-08-14 21:08:13', 'f533fb9d8cb130837c1e'),
(5, 'Juanito López', 'juanito', 'f6ccb3e8d609012238c0b39e60b2c9632b3cdede91e035dad1de43469768f4cc', 'TI987654', '312378885', 'Pedro Pérez', '2005-03-15', '2025-08-21 00:02:39', 'f6ccb3e8d609012238c0b39e60b2c9632b3cdede91e035dad1de43469768f4cc'),
(8, 'Cristian Lopez', 'Cristian', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 'TI987654', '312378885', 'Pablo', '2005-03-15', '2025-08-21 00:31:34', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92'),
(9, 'Felipe', 'Cristian', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', '6373373737', '3788883', 'jose', '2025-08-08', '2025-08-21 00:51:14', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92'),
(10, 'Daniel', 'daniel', '63f04aeadfeb06abaef498e28e847cac293dc6a34d97a99ba61f0ddc3e4b19d9', '183839303030', '28839393', 'Daniel', '2025-08-19', '2025-08-31 22:04:09', 'dfa7a2273567dcd1efffb9a46308e91c20fa13c44c3441bc69cd6a7869b3f7fd'),
(11, 'Yohan', 'yohan', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', '88389939303', '464475858', 'janet', '2025-09-02', '2025-09-01 21:33:53', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
