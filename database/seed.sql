-- Datos de prueba de DevWebCamp. Todas las personas son inventadas.
-- La clave de todas las cuentas es demo1234.
USE devwebcamp;

INSERT INTO categorias (nombre) VALUES
    ('Conferencias'),
    ('Workshops');

INSERT INTO dias (nombre) VALUES
    ('Viernes'),
    ('Sábado');

INSERT INTO horas (hora) VALUES
    ('10:00 - 10:55'),
    ('11:00 - 11:55'),
    ('12:00 - 12:55'),
    ('13:00 - 13:55'),
    ('16:00 - 16:55'),
    ('17:00 - 17:55'),
    ('18:00 - 18:55'),
    ('19:00 - 19:55');

INSERT INTO paquetes (nombre) VALUES
    ('Presencial'),
    ('Virtual'),
    ('Gratis');

INSERT INTO regalos (nombre) VALUES
    ('Stickers'),
    ('Camisa Mujer - Chica'),
    ('Camisa Mujer - Mediana'),
    ('Camisa Mujer - Grande'),
    ('Camisa Hombre - Chica'),
    ('Camisa Hombre - Mediana'),
    ('Camisa Hombre - Grande'),
    ('Taza'),
    ('Libreta');

INSERT INTO ponentes (nombre, apellido, ciudad, pais, imagen, tags, redes) VALUES
    ('Julián', 'Prada', 'Córdoba', 'Argentina', '0012c51057d1da108500b2d2dc607490', 'React,Vue,Angular', '{"facebook": "", "twitter": "", "youtube": "", "instagram": "", "tiktok": "", "github": "https://github.com/github"}'),
    ('Camila', 'Ortega', 'Madrid', 'España', '06c3972d0b88f5ef25707058e884fc66', 'Laravel,Next.js,Remix', '{"facebook": "", "twitter": "", "youtube": "", "instagram": "", "tiktok": "", "github": "https://github.com/github"}'),
    ('Tomás', 'Rivas', 'Montevideo', 'Uruguay', '0ce9a8963fdd9ddb8514c7b2c08cc4e7', 'WordPress,PHP,React', '{"facebook": "", "twitter": "", "youtube": "", "instagram": "", "tiktok": "", "github": "https://github.com/github"}'),
    ('Marcos', 'Duarte', 'Porto Alegre', 'Brasil', '2a41a781d8ae8f0f7a1969c766276b08', 'React,Figma,UX / UI', '{"facebook": "", "twitter": "", "youtube": "", "instagram": "", "tiktok": "", "github": "https://github.com/github"}'),
    ('Irene', 'Salas', 'Bogotá', 'Colombia', '40e01f5c023c7e74c9c372a8126edd97', 'Laravel,Vue.js,GraphQL', '{"facebook": "", "twitter": "", "youtube": "", "instagram": "", "tiktok": "", "github": "https://github.com/github"}'),
    ('Paula', 'Méndez', 'Santiago', 'Chile', '414ffd61380bbf0e9f45cbde4d0cbb7f', 'UX / UI,Figma', '{"facebook": "", "twitter": "", "youtube": "", "instagram": "", "tiktok": "", "github": "https://github.com/github"}'),
    ('Andrés', 'Luna', 'Rosario', 'Argentina', '5332118b8d7690a1b992431802eafab1', 'React,PHP,Laravel', '{"facebook": "", "twitter": "", "youtube": "", "instagram": "", "tiktok": "", "github": "https://github.com/github"}'),
    ('Sofía', 'Beltrán', 'Quito', 'Ecuador', '55c7866df31370ec3299eed6eb63daa1', 'PHP,WordPress,Laravel', '{"facebook": "", "twitter": "", "youtube": "", "instagram": "", "tiktok": "", "github": "https://github.com/github"}'),
    ('Bruno', 'Castro', 'Lima', 'Perú', '6497c66bcc464e26871c046dd5bb86c8', 'Node.js,Docker', '{"facebook": "", "twitter": "", "youtube": "", "instagram": "", "tiktok": "", "github": "https://github.com/github"}'),
    ('Elena', 'Vidal', 'Valencia', 'España', '6727e8ee7f6c642026247fe0556d866d', 'Vue.js,CSS', '{"facebook": "", "twitter": "", "youtube": "", "instagram": "", "tiktok": "", "github": "https://github.com/github"}'),
    ('Diego', 'Marín', 'La Plata', 'Argentina', '6d4629dacbed2e4f5a344282ec2f4f76', 'MySQL,PostgreSQL', '{"facebook": "", "twitter": "", "youtube": "", "instagram": "", "tiktok": "", "github": "https://github.com/github"}'),
    ('Noelia', 'Campos', 'Asunción', 'Paraguay', '90956ece4adbd9f9ccb8f4ae80dc1537', 'JavaScript,TypeScript', '{"facebook": "", "twitter": "", "youtube": "", "instagram": "", "tiktok": "", "github": "https://github.com/github"}');

INSERT INTO eventos (nombre, descripcion, disponibles, categoria_id, dia_id, hora_id, ponente_id) VALUES
    ('Next.js: aplicaciones con gran rendimiento', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 45, 1, 1, 1, 2),
    ('MongoDB: datos sin tablas', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 0, 1, 1, 2, 9),
    ('Tailwind y Figma, de la idea a la pantalla', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 28, 1, 1, 3, 6),
    ('Vue.js con Django para bases de datos', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 30, 1, 1, 4, 10),
    ('DevOps: primeros pasos', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 12, 1, 1, 5, 9),
    ('WordPress y React para sitios veloces', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 36, 1, 1, 6, 3),
    ('React, Angular y Svelte frente a frente', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 50, 1, 1, 7, 1),
    ('SQL que no te hace esperar', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 41, 1, 1, 8, 11),
    ('Remix: el nuevo framework de React', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 30, 1, 2, 1, 2),
    ('TypeScript sin miedo', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 27, 1, 2, 2, 12),
    ('Accesibilidad que se nota', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 24, 1, 2, 3, 6),
    ('GraphQL o REST: cómo elegir', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 21, 1, 2, 4, 5),
    ('Docker para tu equipo', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 18, 1, 2, 5, 9),
    ('Animaciones con CSS', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 15, 1, 2, 6, 10),
    ('Seguridad básica para la web', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 12, 1, 2, 7, 8),
    ('Laravel de punta a punta', 'Una charla práctica, con ejemplos en vivo y tiempo para preguntas.', 9, 1, 2, 8, 7),
    ('Crea una tienda con Next.js', 'Un taller para programar de principio a fin, con ayuda paso a paso.', 30, 2, 1, 1, 2),
    ('Tu primera API con Laravel', 'Un taller para programar de principio a fin, con ayuda paso a paso.', 27, 2, 1, 2, 7),
    ('Diseño de interfaces en Figma', 'Un taller para programar de principio a fin, con ayuda paso a paso.', 24, 2, 1, 3, 6),
    ('Vue.js y Laravel paso a paso', 'Un taller para programar de principio a fin, con ayuda paso a paso.', 21, 2, 1, 4, 5),
    ('Formularios que no fallan', 'Un taller para programar de principio a fin, con ayuda paso a paso.', 18, 2, 1, 5, 12),
    ('Crea un blog con WordPress', 'Un taller para programar de principio a fin, con ayuda paso a paso.', 30, 2, 2, 1, 3),
    ('Componentes reutilizables en React', 'Un taller para programar de principio a fin, con ayuda paso a paso.', 27, 2, 2, 2, 4),
    ('Consultas SQL avanzadas', 'Un taller para programar de principio a fin, con ayuda paso a paso.', 24, 2, 2, 3, 11),
    ('Publica tu sitio con Docker', 'Un taller para programar de principio a fin, con ayuda paso a paso.', 21, 2, 2, 4, 9),
    ('JavaScript moderno', 'Un taller para programar de principio a fin, con ayuda paso a paso.', 18, 2, 2, 5, 12);

INSERT INTO usuarios (nombre, apellido, email, password, confirmado, admin) VALUES
    ('Lucía', 'Ferreyra', 'admin@example.com', '$2y$12$Ek7cVGghzMW81STxD6LcdOyoxxdqsbNCKrQn0YYCjsz99fp4sPepq', 1, 1),
    ('Pedro', 'Gómez', 'asistente@example.com', '$2y$12$Ek7cVGghzMW81STxD6LcdOyoxxdqsbNCKrQn0YYCjsz99fp4sPepq', 1, 0),
    ('Martina', 'Sosa', 'martina@example.com', '$2y$12$Ek7cVGghzMW81STxD6LcdOyoxxdqsbNCKrQn0YYCjsz99fp4sPepq', 1, 0),
    ('Hugo', 'Paz', 'hugo@example.com', '$2y$12$Ek7cVGghzMW81STxD6LcdOyoxxdqsbNCKrQn0YYCjsz99fp4sPepq', 1, 0),
    ('Carla', 'Nieves', 'carla@example.com', '$2y$12$Ek7cVGghzMW81STxD6LcdOyoxxdqsbNCKrQn0YYCjsz99fp4sPepq', 1, 0),
    ('Iván', 'Ríos', 'ivan@example.com', '$2y$12$Ek7cVGghzMW81STxD6LcdOyoxxdqsbNCKrQn0YYCjsz99fp4sPepq', 1, 0),
    ('Rocío', 'Blanco', 'rocio@example.com', '$2y$12$Ek7cVGghzMW81STxD6LcdOyoxxdqsbNCKrQn0YYCjsz99fp4sPepq', 1, 0),
    ('Fabián', 'Torres', 'fabian@example.com', '$2y$12$Ek7cVGghzMW81STxD6LcdOyoxxdqsbNCKrQn0YYCjsz99fp4sPepq', 1, 0),
    ('Valeria', 'Luna', 'valeria@example.com', '$2y$12$Ek7cVGghzMW81STxD6LcdOyoxxdqsbNCKrQn0YYCjsz99fp4sPepq', 1, 0);

INSERT INTO registros (paquete_id, pago_id, token, usuario_id, regalo_id) VALUES
    (1, 'DEMO-PAGO-1', 'a1b2c3d4', 3, 1),
    (2, 'DEMO-PAGO-2', 'b2c3d4e5', 4, NULL),
    (1, 'DEMO-PAGO-3', 'c3d4e5f6', 5, 8),
    (3, NULL, 'd4e5f6a7', 6, NULL),
    (1, 'DEMO-PAGO-4', 'e5f6a7b8', 7, 1),
    (1, 'DEMO-PAGO-5', 'f6a7b8c9', 8, 6),
    (1, 'DEMO-PAGO-6', 'a7b8c9d0', 9, NULL);

INSERT INTO eventos_registros (evento_id, registro_id) VALUES
    (1, 1),
    (3, 1),
    (17, 3),
    (8, 3),
    (12, 5),
    (20, 6);
