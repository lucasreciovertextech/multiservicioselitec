<?php

declare(strict_types=1);

function site_contact(): array
{
    return [
        'phone_display' => '+34 641 57 65 88',
        'phone_href' => 'tel:+34641576588',
        'whatsapp_href' => 'https://wa.me/34641576588?text=' . rawurlencode('Hola, me gustaría información sobre vuestros servicios.'),
        'email' => 'elitec.info.es@gmail.com',
        'instagram' => 'https://instagram.com/multiservicioselitec/reels/',
        'address' => 'Calle Padre Antonio Salelles 9, Oliva, VALENCIA / VALÈNCIA 46780, España',
        'cities' => ['Madrid', 'Alicante', 'Barcelona', 'Valencia'],
    ];
}

function nav_items(): array
{
    return [
        ['href' => '/', 'label' => 'Inicio'],
        ['href' => '/limpieza', 'label' => 'Limpieza'],
        ['href' => '/empleados-del-hogar', 'label' => 'Empleados del hogar'],
        ['href' => '/cuidado-de-mayores', 'label' => 'Cuidado de mayores'],
        ['href' => '/nineras-y-canguros', 'label' => 'Niñeras y canguros'],
        ['href' => '/mantenimiento-y-reformas', 'label' => 'Mantenimiento y reformas'],
        ['href' => '/sobre-nosotros', 'label' => 'Sobre nosotros'],
        ['href' => '/contacto', 'label' => 'Contacto'],
        ['href' => '/blog', 'label' => 'Blog'],
    ];
}

function legal_nav(): array
{
    return [
        ['href' => '/aviso-legal', 'label' => 'Aviso legal'],
        ['href' => '/politica-de-privacidad', 'label' => 'Política de privacidad'],
        ['href' => '/politica-de-cookies', 'label' => 'Política de cookies'],
        ['href' => '/declaracion-de-accesibilidad', 'label' => 'Declaración de accesibilidad'],
    ];
}

function services(): array
{
    return [
        [
            'href' => '/limpieza',
            'title' => 'Limpieza',
            'summary' => 'Limpieza profunda, de oficinas, comunidades, cristales y fin de obra adaptada a cada espacio.',
            'image' => '/media/limpieza-equipo.webp',
            'alt' => 'Tres limpiadoras profesionales con delantales verdes y guantes amarillos trabajando en un salón luminoso y moderno.',
        ],
        [
            'href' => '/empleados-del-hogar',
            'title' => 'Empleados del hogar',
            'summary' => 'Apoyo en las tareas del día a día con un servicio cercano, flexible y de confianza.',
            'image' => '/media/hogar-platos.webp',
            'alt' => 'Una persona sonriente, con delantal puesto, lava los platos.',
        ],
        [
            'href' => '/cuidado-de-mayores',
            'title' => 'Cuidado de mayores',
            'summary' => 'Acompañamiento y atención en el día a día, con cercanía, responsabilidad y tranquilidad para las familias.',
            'image' => '/media/mayores-manzana.webp',
            'alt' => 'Una cuidadora con uniforme le ofrece una manzana a una persona mayor.',
        ],
        [
            'href' => '/nineras-y-canguros',
            'title' => 'Niñeras y canguros',
            'summary' => 'Apoyo de confianza para el cuidado de niños, con un servicio cercano, responsable y adaptado a cada familia.',
            'image' => '/media/ninos-2.webp',
            'alt' => 'Un cuidador y un niño están sentados en una alfombra, coloreando juntos.',
        ],
        [
            'href' => '/mantenimiento-y-reformas',
            'title' => 'Mantenimiento y reformas integrales',
            'summary' => 'Fontanería, electricidad, reparaciones y trabajos de mantenimiento con un servicio de calidad.',
            'image' => '/media/mant-casa.webp',
            'alt' => 'Casa blanca de dos plantas con andamios delante, situada en un patio soleado con árboles.',
        ],
    ];
}

function home_values(): array
{
    return [
        [
            'title' => 'Calidad',
            'text' => 'Trabajamos cada servicio con responsabilidad, atención al detalle y un firme compromiso con la calidad.',
        ],
        [
            'title' => 'Confianza',
            'text' => 'Un trato cercano y profesional, pensado para hogares, oficinas, comunidades y familias.',
        ],
        [
            'title' => 'Cercanía',
            'text' => 'Empresa familiar con más de 10 años de experiencia, sin perder la esencia con la que empezó.',
        ],
        [
            'title' => 'Adaptación',
            'text' => 'Nos ajustamos a las necesidades de cada espacio, cada familia y cada ciudad en la que trabajamos.',
        ],
    ];
}

function about_values(): array
{
    return [
        [
            'title' => 'Calidad',
            'text' => 'Cuidamos cada servicio para ofrecer resultados a la altura de lo que nuestros clientes necesitan.',
        ],
        [
            'title' => 'Confianza',
            'text' => 'Trabajamos desde la cercanía y la responsabilidad, construyendo relaciones duraderas con cada cliente.',
        ],
        [
            'title' => 'Compromiso',
            'text' => 'Nos implicamos en cada trabajo, buscando siempre la mejor solución según cada caso.',
        ],
        [
            'title' => 'Adaptación',
            'text' => 'Hemos crecido escuchando a nuestros clientes y ampliando servicios para responder a nuevas necesidades.',
        ],
    ];
}

function cleaning_types(): array
{
    return [
        'Limpieza profunda',
        'Limpieza de oficinas',
        'Limpieza de comunidades',
        'Limpieza de cristales',
        'Limpiezas de fin de obra',
    ];
}

function childcare_items(): array
{
    return [
        ['title' => 'Canguros', 'text' => 'Para necesidades puntuales o por horas.'],
        ['title' => 'Niñeras', 'text' => 'Apoyo más continuo según cada familia.'],
        ['title' => 'Atención personalizada', 'text' => 'Nos adaptamos a horarios y necesidades concretas.'],
        ['title' => 'Servicio de confianza', 'text' => 'Cuidado responsable con trato cercano.'],
    ];
}

function maintenance_items(): array
{
    return [
        [
            'title' => 'Fontanería',
            'text' => 'Reparaciones, ajustes y trabajos básicos de fontanería para mantener tu espacio en buen estado.',
        ],
        [
            'title' => 'Electricidad',
            'text' => 'Pequeñas actuaciones eléctricas, revisiones e intervenciones para resolver incidencias habituales.',
        ],
        [
            'title' => 'Pequeñas reparaciones',
            'text' => 'Arreglos y trabajos tipo manitas para solucionar desperfectos o mejoras puntuales.',
        ],
        [
            'title' => 'Mantenimiento general',
            'text' => 'Acciones de mantenimiento para hogares, oficinas y comunidades.',
        ],
        [
            'title' => 'Pequeñas reformas',
            'text' => 'Mejoras y reformas de menor escala adaptadas a cada necesidad.',
        ],
    ];
}

function gallery(): array
{
    $alts = [
        '01' => 'Dos limpiadores con camisas naranjas y monos verdes limpian una moderna cocina blanca.',
        '02' => 'Una persona con delantal limpia una superficie junto a una gran ventana con un pulverizador y un paño.',
        '03' => 'Una persona con un mono verde aspira una habitación limpia y moderna.',
        '04' => 'Una camarera de hotel, uniformada, alisa las sábanas blancas de una cama hecha en una habitación luminosa y moderna.',
        '05' => 'Una persona coloca una baldosa grande y oscura en su sitio sobre una capa de mortero peinado con un mazo de goma.',
        '06' => 'Tres limpiadoras profesionales con delantales verdes y guantes amarillos trabajando en un salón luminoso y moderno.',
        '07' => 'Una persona con uniforme rosa friega el suelo debajo de una cama en un dormitorio.',
        '08' => 'Personal de limpieza con uniformes verdes trabajando en una casa.',
        '09' => 'Obreros de la construcción colocan ladrillos rojos para un muro en una obra cerca de un generador azul.',
        '10' => 'Un trabajador de la construcción con un casco amarillo y un cinturón de herramientas en una obra.',
        '11' => 'Una persona utiliza una llana dentada para extender mortero adhesivo sobre una superficie para la instalación de azulejos.',
        '12' => 'Una persona que lleva guantes de trabajo coloca un ladrillo rojo.',
        '13' => 'Primer plano de unas manos que utilizan una llana para alisar el hormigón fresco.',
        '14' => 'Un albañil con guantes amarillos coloca un ladrillo rojo sobre el mortero con una llana, frente a una pared de ladrillos.',
        '15' => 'Primer plano de unas manos que utilizan una llana para aplicar mortero entre ladrillos rojos en una pared.',
        '16' => 'Las herramientas de fontanería, que incluyen una llave inglesa.',
        '17' => 'Un patio con baldosas cuadradas de color marrón claro.',
        '18' => 'Una piscina rectangular de agua azul claro y una terraza de madera.',
        '19' => 'Una persona que lleva guantes de goma de color amarillo brillante.',
        '20' => 'Una piscina rectangular al aire libre ubicada en una terraza de madera.',
        '21' => 'Una cocina moderna con armarios blancos, encimera negra y suelo de baldosas a cuadros blancas y negras.',
        '22' => 'Dos tumbonas se encuentran en un patio de color gris claro junto a una piscina rectangular iluminada por la noche.',
    ];

    $photos = [];
    foreach ($alts as $id => $alt) {
        $photos[] = ['src' => '/media/gallery/' . $id . '.webp', 'alt' => $alt];
    }

    return $photos;
}

function posts(): array
{
    return [
        [
            'slug' => 'saque-el-maximo-partido-a-la-nueva-estacion-con-estas-simples-recomendaciones',
            'title' => 'Saque el máximo partido a la nueva estación con estas simples recomendaciones.',
            'date' => '6 de febrero de 2025',
            'author' => 'Production Admin',
            'excerpt' => 'El cambio de estación es un motivo más que de peso para proponerse cosas. Ya sea empezar a comer mejor o limpiar y ordenar el garaje, le ofrecemos algunos consejos para llevarlas a cabo con éxito.',
            'image' => '/media/blog/estacion.jpg',
            'image_alt' => 'Una persona pasa junto a una furgoneta antigua.',
            'paragraphs' => [
                'El cambio de estación es un motivo más que de peso para proponerse cosas. Ya sea empezar a comer mejor o limpiar y ordenar el garaje, le ofrecemos algunos consejos para llevarlas a cabo con éxito.',
                'Las listas son una forma estupenda de organizarse y seguir una línea de trabajo. Anote tanto los asuntos importantes como los menos significativos que desee conseguir.',
                'No olvide revisar la lista y ver si todo discurre según lo establecido. Que no consiga los objetivos importantes de forma inmediata no quiere decir que no esté en el buen camino.',
                'Cuando logre alcanzar un objetivo, independientemente de la relevancia e importancia que este tenga, no olvide darse una palmada en la espalda.',
                'El positivismo es un factor esencial para conseguir el éxito. En lugar de darle vueltas a las cosas que no han salido excesivamente bien, piense en las que sí lo han hecho.',
            ],
        ],
        [
            'slug' => 'mantengase-en-contacto-con-los-visitantes-del-sitio-y-refuerce-la-lealtad',
            'title' => 'Manténgase en contacto con los visitantes del sitio y refuerce la lealtad',
            'date' => '',
            'author' => '',
            'excerpt' => 'Hay muchos buenos motivos para comunicarse con los visitantes del sitio. Puede detallarles las ventas y los nuevos productos u ofrecerles información y consejos.',
            'image' => '/media/blog/plaza.jpeg',
            'image_alt' => 'Plaza urbana con gente paseando.',
            'paragraphs' => [
                'Hay muchos buenos motivos para comunicarse con los visitantes del sitio. Puede detallarles las ventas y los nuevos productos u ofrecerles información y consejos.',
                'A continuación se explican algunas razones para incluir el blogging (o redacción y mantenimiento de un blog) en su rutina diaria.',
                'Es una forma fácil de interactuar con los visitantes del sitio.',
                'Cuando aprenda a usarlo, le resultará fácil escribir una entrada en el blog. Las publicaciones no tienen por qué ser largas ni complicadas. Simplemente escriba sobre lo que sabe e intente hacerlo lo mejor posible.',
                'Cuando escriba una entrada en el blog, puede dar a conocer su personalidad. Esta puede ser una herramienta estupenda para mostrar su propia personalidad.',
                'Los blogs son una herramienta de comunicación magnífica. Suelen ser más largos que las publicaciones en las redes sociales, por lo que tiene más espacio para compartir opiniones, consejos y mucho más.',
                'A los motores de búsqueda les gustan los sitios que publican contenido novedoso, y los blogs son una forma estupenda de hacerlo. Con metadatos relevantes para cada publicación, será mucho más fácil para los motores de búsqueda encontrar su contenido.',
                'Cada vez que realiza una nueva publicación, la gente que se haya suscrito al blog tendrá un motivo para volver a entrar. Si la publicación es buena, la compartirán con otras personas, lo que atraerá incluso más tráfico.',
                'Mantener un blog en su sitio es completamente gratuito. Si quiere, puede contratar a blogueros o asignarle este tipo de tareas a alguien de su empresa.',
                'Un blog es una forma estupenda de crear su propia marca distintiva. Escriba sobre asuntos que estén relacionados con su sector y sus clientes.',
            ],
        ],
        [
            'slug' => 'consejos-para-escribir-entradas-de-blog-brillantes-que-incrementen-el-trafico-de-su-sitio',
            'title' => 'Consejos para escribir entradas de blog brillantes que incrementen el tráfico de su sitio',
            'date' => '',
            'author' => '',
            'excerpt' => 'Escriba sobre algo que sepa. Si no sabe mucho sobre un tema en concreto que sea del interés de los lectores, invite a un experto a que lo haga por usted.',
            'image' => '/media/blog/escribir.jpg',
            'image_alt' => 'Persona escribiendo en un escritorio con un ordenador portátil.',
            'paragraphs' => [
                'Escriba sobre algo que sepa. Si no sabe mucho sobre un tema en concreto que sea del interés de los lectores, invite a un experto a que lo haga por usted.',
                'Nadie conoce a su público mejor que usted, por lo que téngalo en cuenta a la hora de escribir las entradas del blog. Escriba sobre cosas que le preocupen. Si tiene una página de Facebook corporativa, consúltela para encontrar temas sobre los que escribir.',
                'Cuando tenga una buena idea para la publicación, escriba el primer borrador. A algunos les gusta empezar primero por el título y luego seguir escribiendo. A otros les gusta empezar con los subtítulos y seguir desde ahí. Elija lo que mejor le convenga.',
                'Asegúrese de incluir en el blog imágenes de alta calidad. Las imágenes fragmentan el texto y facilitan su lectura. Asimismo, transmiten emociones o ideas que son difíciles de expresar con palabras.',
                'Cuando esté contento con el texto, déjelo por un par de días y luego, vuelva a leerlo. Probablemente quiera añadir algo más, y querrá quitar un par de cosas. Déjeselo a un amigo o compañero para que lo lea y asegúrese de que no haya errores. Cuando esté listo para publicarlo, sin errores, configúrelo en el blog y publíquelo.',
            ],
        ],
    ];
}

function post_by_slug(string $slug): ?array
{
    foreach (posts() as $post) {
        if ($post['slug'] === $slug) {
            return $post;
        }
    }

    return null;
}

function privacy_blocks(): array
{
    return [
        [
            'title' => 'Uso y tratamiento de datos de carácter personal',
            'text' => 'Le informamos que los datos de carácter personal que pudieran proporcionarse, a través de este sitio web, así como los que pudiera facilitar en el futuro en el marco de su relación jurídica con esta entidad, serán incorporados a nuestra base de datos.',
        ],
        [
            'title' => 'Responsable del tratamiento',
            'text' => 'Somos responsables de los datos recogidos en el formulario correspondiente.',
        ],
        [
            'title' => 'Necesidad del tratamiento',
            'text' => 'La comunicación de sus datos a través del formulario correspondiente es obligatoria para que podamos contactar.',
        ],
        [
            'title' => 'Finalidades del tratamiento y legitimación del tratamiento',
            'text' => 'Gestionar, administrar, prestarle los servicios o facilitarle los productos que solicite y, en su caso, para el cumplimiento y ejecución de los contratos que pudiera celebrar, conocer mejor sus gustos y adecuar los servicios a sus preferencias. Enviarle, por correo postal, correo electrónico y otros medios de comunicación electrónica equivalente, comunicaciones comerciales y publicitarias sobre nuestros productos y/o servicios.',
        ],
        [
            'title' => 'Destinatarios',
            'text' => 'Contratamos con alguna entidad que presta servicios como los de mantenimiento y hosting, a través de contratos de encargo del tratamiento para dar soporte a los fines de tratamiento indicados.',
        ],
        [
            'title' => 'Plazo de conservación de datos',
            'text' => 'Conservaremos sus datos mientras se mantenga el tratamiento y no solicite la supresión de los mismos.',
        ],
        [
            'title' => 'Derechos',
            'text' => 'Podrá ejercitar los derechos de acceso, rectificación, supresión, limitación al tratamiento, oposición, portabilidad y derecho a no ser objeto de una decisión basada únicamente en el tratamiento automatizado, mediante comunicación escrita al domicilio indicado en el aviso legal, y a revocar su consentimiento sin efectos retroactivos u oponerse a la recepción de comunicaciones comerciales.',
        ],
        [
            'title' => 'Modificación de la política de privacidad',
            'text' => 'Nos reservamos el derecho a modificar su Política de Privacidad, de acuerdo a nuestro propio criterio, o motivado por un cambio doctrinal de la Autoridad competente en Protección de Datos, legislativo o jurisprudencial. El uso de la Web después de dichos cambios implicará la aceptación de éstos.',
        ],
        [
            'title' => 'Legislación aplicable',
            'text' => 'Cualquier controversia que se derive del uso de este Site será regida, interpretada y sometida de acuerdo con las leyes de España.',
        ],
    ];
}
