-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-11-2025 a las 03:20:07
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `icecream_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cart`
--

CREATE TABLE `cart` (
  `id` varchar(20) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `product_id` varchar(20) NOT NULL,
  `price` varchar(10) NOT NULL,
  `qty` varchar(2) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `message`
--

CREATE TABLE `message` (
  `id` varchar(255) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders`
--

CREATE TABLE `orders` (
  `id` varchar(20) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `seller_id` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `number` varchar(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(200) NOT NULL,
  `address_type` varchar(10) NOT NULL,
  `method` varchar(50) NOT NULL,
  `product_id` varchar(20) NOT NULL,
  `price` varchar(10) NOT NULL,
  `qty` varchar(2) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) NOT NULL DEFAULT 'in progress',
  `payment_status` varchar(255) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `products`
--

CREATE TABLE `products` (
  `id` varchar(255) NOT NULL,
  `seller_id` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `stock` int(100) NOT NULL,
  `product_detail` varchar(500) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `products`
--

INSERT INTO `products` (`id`, `seller_id`, `name`, `price`, `image`, `stock`, `product_detail`, `status`) VALUES
('DIgr2X2AnnBVSTmvylsy', 'Q6tohWBxdYlPkVFfGXKT', 'Vainilla Clásica', '30', 'boc.webp', 10, 'Preparada con vainas naturales, suave y aromática. Un clásico que nunca falla.', 'active'),
('34Ksf3qMjV6zd7vGpqBu', 'Q6tohWBxdYlPkVFfGXKT', 'Chocolate Intenso', '15', '687180636_012c012ccc@2x.jpg', 20, 'Un helado cremoso elaborado con cacao puro, de sabor profundo y textura sedosa. El favorito de los amantes del chocolate.', 'active'),
('tuRtIjCXTebFgxil9MkV', 'Q6tohWBxdYlPkVFfGXKT', 'Frutos Rojos Silvestres', '15', '547235148_012c012ccc@2x.jpg', 5, 'Mezcla perfecta de frutillas, frambuesas y arándanos. Refrescante, vibrante y ligeramente ácido.', 'active'),
('EQXOb4b6XcvDHTop0MmB', 'Q6tohWBxdYlPkVFfGXKT', 'Dulce de Leche Artesanal', '9', 'product8.jpg', 2, 'Cremoso y dulce, con auténtico dulce de leche argentino. Puro placer en cada cucharada.', 'active'),
('3bOc0U8JGr1gT1alr4KP', 'Q6tohWBxdYlPkVFfGXKT', 'Helado misterioso', '20', 'product1.jpg', 2, 'Helado misterioso, con sabores que dejarán curiosos a cualquiera que lo compre.', 'active'),
('N7x9G0QnGYV8EoucTkW2', 'Q6tohWBxdYlPkVFfGXKT', 'Menta con Chips de Chocolate', '5', '687180662_012c012ccc@2x.jpg', 10, 'Sabor mentolado suave, acompañado de trocitos de chocolate crocante. Refrescante y delicioso.', 'active'),
('LPIWI8YVN4ajdl4lVeYR', 'Q6tohWBxdYlPkVFfGXKT', 'Cookies & Cream', '10', 'product.webp', 6, 'Base cremosa de vainilla con galletas crocantes trituradas. Una combinación irresistible.', 'active'),
('uBYzyr6EkZ0TQksL99sf', 'Q6tohWBxdYlPkVFfGXKT', 'Limón Helado', '24', '535405916_012c012ccc@2x.jpg', 20, 'Intensamente fresco, con jugo de limón natural. Perfecto para días calurosos.', 'active'),
('xHF5S5pAFdidgaetnTX5', 'Q6tohWBxdYlPkVFfGXKT', 'Caramelo Salado', '20', 'product2-removebg-preview.png', 20, 'Caramelo casero equilibrado con un toque de sal marina. Cremoso, goloso y moderno.', 'active'),
('bogW0n96OEvKrT7kvtoq', 'Q6tohWBxdYlPkVFfGXKT', 'Chocolate Blanco & Frutilla', '19', 'product13-removebg-preview.png', 10, 'Dulzura del chocolate blanco combinada con un remolino de salsa de frutilla. Un equilibrio perfecto.', 'active'),
('f4VWy0oRxoUMq6KqtFqW', 'Q6tohWBxdYlPkVFfGXKT', 'Coco Cremoso', '99', '514215896_012c012ccc@2x.jpg', 9, 'Helado tropical elaborado con leche de coco. Ligero, dulce y muy refrescante.', 'active'),
('QEriDg1fpdTyamowx2DY', 'Q6tohWBxdYlPkVFfGXKT', 'Café Espresso', '50', 'product9.jpg', 30, 'Aroma intenso de café molido, con sabor profundo y cuerpo cremoso. Ideal para los amantes del café.', 'active'),
('Gg6dKwvaR2BUOVEAD43Y', 'Q6tohWBxdYlPkVFfGXKT', 'Chocolate Intenso', '55', 'product15-removebg-preview.png', 3, 'Este chocolate es traído desde Cordoba.', 'active'),
('sRceKEKpc80320yY01nx', 'Q6tohWBxdYlPkVFfGXKT', 'Mix de helados', '33', 'product3-removebg-preview.png', 20, 'Se puede pedir hasta 3 bochas de helados, que quieran, más un cucurucho comestible.', 'active'),
('9HNQFcrrZpYdxo00Axyi', 'Q6tohWBxdYlPkVFfGXKT', 'Avellana Tostada', '24', 'product10.jpg', 5, 'Sabor suave y elaborado con avellanas de calidad premium. Elegante y delicioso en cada bocado.', 'active');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sellers`
--

CREATE TABLE `sellers` (
  `id` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `sellers`
--

INSERT INTO `sellers` (`id`, `name`, `email`, `password`, `image`) VALUES
('Q6tohWBxdYlPkVFfGXKT', 'Matias', 'robertocarlos@hotmail.com', 'f3933f9118391cfd0a284b832654ff4a0678d404', 'MX8mzIYZwzUcZl2UD4B1.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `wishlist`
--

CREATE TABLE `wishlist` (
  `id` varchar(255) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
