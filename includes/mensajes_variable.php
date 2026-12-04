<style>
    .table-success {
        background-color: #d1e7dd;
        color: #0f5132;
    }
</style>

<?php

$mensajes = [
    [
        'Nombre_completo' => 'Ana García López',
        'email' => 'ana.garcia@example.com',
        'asunto' => 'Consulta sobre horarios',
        'mensaje' => 'Hola, ¿podrían indicarme el horario de atención durante los fines de semana? Gracias.',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Carlos Martín Ruiz',
        'email' => 'carlos.martin@example.com',
        'asunto' => 'Información de servicios',
        'mensaje' => 'Me gustaría recibir información detallada sobre los servicios que ofrecen.',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Lucía Fernández Pérez',
        'email' => 'lucia.fernandez@example.com',
        'asunto' => 'Solicitud de presupuesto',
        'mensaje' => 'Quisiera solicitar un presupuesto para un proyecto pequeño. ¿Qué datos necesitan?',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'David Sánchez Romero',
        'email' => 'david.sanchez@example.com',
        'asunto' => 'Problema con el formulario',
        'mensaje' => 'He intentado enviar el formulario de contacto, pero aparece un error. ¿Podrían ayudarme?',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Marta López Díaz',
        'email' => 'marta.lopez@example.com',
        'asunto' => 'Disponibilidad',
        'mensaje' => '¿Tienen disponibilidad para una cita la próxima semana?',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Javier Torres Moreno',
        'email' => 'javier.torres@example.com',
        'asunto' => 'Colaboración',
        'mensaje' => 'Estoy interesado en explorar una posible colaboración profesional.',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Elena Ruiz Navarro',
        'email' => 'elena.ruiz@example.com',
        'asunto' => 'Factura',
        'mensaje' => 'Necesito una copia de la factura correspondiente a mi último pedido.',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Pablo Jiménez Castro',
        'email' => 'pablo.jimenez@example.com',
        'asunto' => 'Cambio de datos',
        'mensaje' => 'Quisiera actualizar los datos de contacto asociados a mi cuenta.',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Sara Moreno Gil',
        'email' => 'sara.moreno@example.com',
        'asunto' => 'Estado de solicitud',
        'mensaje' => '¿Podrían informarme del estado de la solicitud que envié hace unos días?',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Álvaro Romero Ortega',
        'email' => 'alvaro.romero@example.com',
        'asunto' => 'Información general',
        'mensaje' => 'Me gustaría conocer mejor cómo funciona vuestro servicio.',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Carmen Navarro León',
        'email' => 'carmen.navarro@example.com',
        'asunto' => 'Incidencia técnica',
        'mensaje' => 'La página no carga correctamente desde mi teléfono móvil.',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Miguel Ángel Díaz',
        'email' => 'miguel.diaz@example.com',
        'asunto' => 'Métodos de pago',
        'mensaje' => '¿Qué métodos de pago aceptan actualmente?',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Paula Castro Vega',
        'email' => 'paula.castro@example.com',
        'asunto' => 'Cancelación',
        'mensaje' => 'Quisiera conocer el procedimiento para cancelar una reserva.',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Sergio Ortiz Molina',
        'email' => 'sergio.ortiz@example.com',
        'asunto' => 'Solicitud de catálogo',
        'mensaje' => '¿Podrían enviarme un catálogo actualizado de sus productos?',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Nuria Delgado Pérez',
        'email' => 'nuria.delgado@example.com',
        'asunto' => 'Reclamación',
        'mensaje' => 'Quiero comunicar una incidencia relacionada con un servicio reciente.',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Diego Herrera Sánchez',
        'email' => 'diego.herrera@example.com',
        'asunto' => 'Confirmación de cita',
        'mensaje' => '¿Podrían confirmar si mi cita sigue programada para el jueves?',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Isabel Molina Cruz',
        'email' => 'isabel.molina@example.com',
        'asunto' => 'Acceso a la cuenta',
        'mensaje' => 'No consigo acceder a mi cuenta aunque he restablecido la contraseña.',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Adrián Vega Martín',
        'email' => 'adrian.vega@example.com',
        'asunto' => 'Propuesta comercial',
        'mensaje' => 'Me gustaría presentarles una propuesta comercial que puede resultar interesante.',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Rocío León Torres',
        'email' => 'rocio.leon@example.com',
        'asunto' => 'Ubicación',
        'mensaje' => '¿Podrían facilitarme la dirección exacta de sus oficinas?',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Fernando Gil Ramos',
        'email' => 'fernando.gil@example.com',
        'asunto' => 'Plazos de entrega',
        'mensaje' => '¿Cuál es el plazo estimado de entrega para los pedidos realizados esta semana?',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Claudia Pérez Romero',
        'email' => 'claudia.perez@example.com',
        'asunto' => 'Solicitud de documentación',
        'mensaje' => 'Necesito recibir la documentación informativa del servicio.',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Manuel Cruz Sánchez',
        'email' => 'manuel.cruz@example.com',
        'asunto' => 'Descuento',
        'mensaje' => '¿Disponen de descuentos para clientes habituales?',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Beatriz Ramos López',
        'email' => 'beatriz.ramos@example.com',
        'asunto' => 'Sugerencia',
        'mensaje' => 'Creo que sería útil añadir una sección de preguntas frecuentes a la web.',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Óscar Molina García',
        'email' => 'oscar.molina@example.com',
        'asunto' => 'Error en el pedido',
        'mensaje' => 'He recibido un producto distinto al que aparece en la confirmación del pedido.',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Patricia Herrera Gil',
        'email' => 'patricia.herrera@example.com',
        'asunto' => 'Atención al cliente',
        'mensaje' => '¿Cuál es el mejor medio para contactar con el departamento de atención al cliente?',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Raúl Ortega Díaz',
        'email' => 'raul.ortega@example.com',
        'asunto' => 'Información sobre tarifas',
        'mensaje' => 'Quisiera conocer las tarifas y posibles costes adicionales.',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Silvia Martín Vega',
        'email' => 'silvia.martin@example.com',
        'asunto' => 'Modificación de reserva',
        'mensaje' => 'Necesito cambiar la fecha de una reserva que realicé recientemente.',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Andrés León Pérez',
        'email' => 'andres.leon@example.com',
        'asunto' => 'Solicitud de reunión',
        'mensaje' => '¿Sería posible concertar una reunión para comentar algunos detalles?',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Teresa Sánchez Gil',
        'email' => 'teresa.sanchez@example.com',
        'asunto' => 'Protección de datos',
        'mensaje' => 'Quisiera saber cómo puedo ejercer mis derechos de protección de datos.',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Iván Moreno Ruiz',
        'email' => 'ivan.moreno@example.com',
        'asunto' => 'Problema con el pago',
        'mensaje' => 'El pago aparece como rechazado, pero el importe figura retenido en mi banco.',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Julia Díaz Navarro',
        'email' => 'julia.diaz@example.com',
        'asunto' => 'Opinión sobre el servicio',
        'mensaje' => 'Quería felicitarles por la atención recibida y compartir una valoración positiva.',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Gonzalo Castro Martín',
        'email' => 'gonzalo.castro@example.com',
        'asunto' => 'Alta de usuario',
        'mensaje' => '¿Qué pasos debo seguir para dar de alta a un nuevo usuario?',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Alicia Torres Romero',
        'email' => 'alicia.torres@example.com',
        'asunto' => 'Horario en festivos',
        'mensaje' => '¿Mantienen el mismo horario durante los días festivos?',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Héctor Pérez Molina',
        'email' => 'hector.perez@example.com',
        'asunto' => 'Reembolso',
        'mensaje' => 'Quisiera solicitar información sobre el proceso y los plazos de reembolso.',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Marina Gil Fernández',
        'email' => 'marina.gil@example.com',
        'asunto' => 'Características del producto',
        'mensaje' => '¿Podrían ampliarme la información sobre las características del producto?',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Rubén Navarro Ortiz',
        'email' => 'ruben.navarro@example.com',
        'asunto' => 'Suscripción',
        'mensaje' => 'Me gustaría saber cómo puedo cambiar el tipo de suscripción.',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Eva Romero Cruz',
        'email' => 'eva.romero@example.com',
        'asunto' => 'Accesibilidad web',
        'mensaje' => '¿La web dispone de opciones de accesibilidad para usuarios con dificultades visuales?',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Francisco Vega López',
        'email' => 'francisco.vega@example.com',
        'asunto' => 'Pedido pendiente',
        'mensaje' => 'Mi pedido todavía aparece como pendiente. ¿Podrían revisar si hay alguna incidencia?',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Cristina Ruiz Martín',
        'email' => 'cristina.ruiz@example.com',
        'asunto' => 'Prácticas profesionales',
        'mensaje' => 'Quisiera saber si aceptan solicitudes para realizar prácticas profesionales.',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Mario Sánchez Díaz',
        'email' => 'mario.sanchez@example.com',
        'asunto' => 'Actualización de datos',
        'mensaje' => '¿Cómo puedo modificar mi dirección de correo electrónico?',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Laura Ortiz Pérez',
        'email' => 'laura.ortiz@example.com',
        'asunto' => 'Servicio para empresas',
        'mensaje' => '¿Ofrecen condiciones especiales para clientes empresariales?',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'José Manuel Gil',
        'email' => 'jose.gil@example.com',
        'asunto' => 'Consulta sobre garantía',
        'mensaje' => '¿Qué cobertura incluye la garantía y cuánto tiempo tiene de duración?',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Inés Herrera Moreno',
        'email' => 'ines.herrera@example.com',
        'asunto' => 'Problema de navegación',
        'mensaje' => 'Al pulsar algunos enlaces de la web, la página muestra un mensaje de error.',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Alberto Delgado Ruiz',
        'email' => 'alberto.delgado@example.com',
        'asunto' => 'Solicitud de demostración',
        'mensaje' => '¿Sería posible concertar una demostración antes de contratar el servicio?',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Natalia Cruz Martín',
        'email' => 'natalia.cruz@example.com',
        'asunto' => 'Newsletter',
        'mensaje' => 'Quiero suscribirme a vuestro boletín para recibir novedades.',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Víctor Ramos Sánchez',
        'email' => 'victor.ramos@example.com',
        'asunto' => 'Baja de newsletter',
        'mensaje' => 'Solicito que se elimine mi dirección de la lista de correo informativo.',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Amalia López Torres',
        'email' => 'amalia.lopez@example.com',
        'asunto' => 'Información de disponibilidad',
        'mensaje' => '¿Está disponible actualmente el producto que aparece en su página web?',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Tomás Fernández Gil',
        'email' => 'tomas.fernandez@example.com',
        'asunto' => 'Incidencia con la reserva',
        'mensaje' => 'No he recibido el correo de confirmación de mi reserva.',
        'visto' => true
    ],
    [
        'Nombre_completo' => 'Mónica Ortega Castro',
        'email' => 'monica.ortega@example.com',
        'asunto' => 'Contacto con departamento',
        'mensaje' => '¿Podrían indicarme cómo contactar directamente con el departamento técnico?',
        'visto' => false
    ],
    [
        'Nombre_completo' => 'Enrique Martín Navarro',
        'email' => 'enrique.martin@example.com',
        'asunto' => 'Agradecimiento',
        'mensaje' => 'Muchas gracias por la rapidez y amabilidad con la que resolvieron mi consulta.',
        'visto' => true
    ]
];

?>