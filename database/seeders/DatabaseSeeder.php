<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Agency;
use App\Models\User;
use App\Models\TripCategory;
use App\Models\Trip;
use App\Models\Program;
use App\Models\PricingGroup;
use App\Models\PricingInstallment;
use App\Models\Bus;
use App\Models\BusSeat;
use App\Models\Accommodation;
use App\Models\Room;
use App\Models\ItineraryDay;
use App\Models\ItineraryActivity;
use App\Models\Traveler;
use App\Models\TripBooking;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Service;
use App\Models\Setting;
use App\Models\NotificationTemplate;
use App\Models\NotificationRule;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        if (Agency::where('is_installed', true)->exists()) {
            return;
        }

        $agency = Agency::create([
            'name' => 'Young Travel',
            'admin_name' => 'Admin Young Travel',
            'email' => 'reservas@youngtravel.online',
            'phone' => '+51 962 123 575',
            'welcome_phrase' => 'Brindamos experiencias turísticas únicas e inolvidables, ofreciendo un servicio de alta calidad, seguro y personalizado.',
            'about' => 'Somos profesionales dedicados al sector turismo, con formación académica y licenciatura en ciencias administrativas, turismo y hotelería. Nuestro compromiso es ofrecer un servicio de excelencia, promoviendo un turismo responsable, seguro y de calidad.

Nuestra misión es brindar una atención personalizada que permita a cada visitante vivir una experiencia única e inolvidable. Para ello, contamos con un equipo altamente capacitado en el área de guiado turístico y atención al cliente, comprometido con el bienestar y la satisfacción de nuestros pasajeros.

Nos comprometemos a atender a cada cliente con profesionalismo, responsabilidad y calidez humana, contando con un equipo altamente capacitado que garantiza un viaje confiable, cómodo y enriquecedor, promoviendo el turismo de manera responsable y sostenible.',
            'address' => 'Jr. José Olaya 210, Huánuco, Perú',
            'ruc' => '20123456789',
            'active_theme' => 'ethos_earth',
            'is_installed' => true,
        ]);

        $admin = User::create([
            'name' => 'Admin Young Travel',
            'email' => 'reservas@youngtravel.online',
            'phone' => '+51 962 123 575',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
        ]);

        $categoriaAventura = TripCategory::create(['name' => 'Aventura', 'slug' => 'aventura', 'description' => 'Trekking, naturaleza y deportes de aventura', 'icon' => 'fa-mountain', 'is_active' => true]);
        $categoriaCultural = TripCategory::create(['name' => 'Cultural', 'slug' => 'cultural', 'description' => 'Historia, tradiciones y patrimonio cultural', 'icon' => 'fa-landmark', 'is_active' => true]);
        $categoriaNaturaleza = TripCategory::create(['name' => 'Naturaleza', 'slug' => 'naturaleza', 'description' => 'Ecoturismo, lagunas y paisajes naturales', 'icon' => 'fa-leaf', 'is_active' => true]);
        $categoriaFullDay = TripCategory::create(['name' => 'Full Day', 'slug' => 'full-day', 'description' => 'Escapadas de un día desde Huánuco', 'icon' => 'fa-sun', 'is_active' => true]);

        // ===== PROGRAMA 1: Huánuco + Tingo María 2D/1N =====
        $prog1 = Program::create([
            'name' => 'Huánuco y Tingo María 2D/1N',
            'slug' => 'huanuco-tingo-maria-2d1n',
            'trip_category_id' => $categoriaAventura->id,
            'description' => 'Descubre los encantos de Huánuco y el Parque Nacional Tingo María en un viaje de 2 días. Ideal para grupos escolares y familias.',
            'duration_days' => 2,
            'age_range' => '8-99',
            'is_active' => true,
        ]);

        $viaje1 = Trip::create([
            'reference' => 'C002-2025',
            'name' => 'Huánuco + Tingo María 2D/1N',
            'slug' => 'huanuco-tingo-maria-2d1n',
            'trip_category_id' => $categoriaAventura->id,
            'destination' => 'Huánuco y Tingo María, Perú',
            'start_date' => '2026-01-15',
            'end_date' => '2026-12-20',
            'description' => 'Un recorrido por la ciudad de Huánuco y el Parque Nacional Tingo María. Incluye visita a Kotosh, Puente Calicanto, Catedral de Huánuco, Túnel de Carpish, Cueva de las Lechuzas, Catarata Santa Carmen y más. Precio especial por persona: S/235.',
            'image' => null,
            'status' => 'on_sale',
            'total_spots' => 40,
            'occupied_spots' => 0,
        ]);

        $precio1 = PricingGroup::create(['trip_id' => $viaje1->id, 'name' => 'General', 'is_active' => true]);
        PricingInstallment::create(['pricing_group_id' => $precio1->id, 'name' => 'Pago único', 'due_date' => '2026-01-01', 'amount' => 235.00, 'order' => 1]);

        $it1d1 = ItineraryDay::create(['trip_id' => $viaje1->id, 'day_number' => 1, 'date' => null, 'title' => 'Full Day Huánuco Tradicional']);
        ItineraryActivity::create(['itinerary_day_id' => $it1d1->id, 'time' => '11:00', 'title' => 'Inicio del recorrido', 'description' => 'Salida desde Huánuco', 'type' => 'transport', 'order' => 1]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d1->id, 'time' => null, 'title' => 'Plaza de Armas de Huánuco', 'description' => 'Visita a la plaza principal', 'type' => 'activity', 'order' => 2]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d1->id, 'time' => null, 'title' => 'Catedral de Huánuco', 'description' => 'Visita a la Catedral donde se encuentra el "Señor de Burgos"', 'type' => 'activity', 'order' => 3]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d1->id, 'time' => null, 'title' => 'Iglesia San Sebastián', 'description' => 'Conoce la Iglesia San Sebastián de la "Muy Noble y Leal Ciudad de los Caballeros de León de Huánuco"', 'type' => 'activity', 'order' => 4]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d1->id, 'time' => null, 'title' => 'Puente Calicanto', 'description' => 'Puente histórico hecho de piedra de canto rodado, cal, arena y claras de huevo', 'type' => 'activity', 'order' => 5]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d1->id, 'time' => null, 'title' => 'Zona Arqueológica de Kotosh', 'description' => 'Más de 4000 años de antigüedad. Destaca el Templo de las Manos Cruzadas y el centro Magnético. Observaremos el Quilla Rumi (Piedra en forma de luna)', 'type' => 'activity', 'order' => 6]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d1->id, 'time' => null, 'title' => 'Almuerzo Regional', 'description' => 'En el recreo El Bambú', 'type' => 'food', 'order' => 7]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d1->id, 'time' => null, 'title' => 'Ermitas de las Pampas', 'description' => 'Visita a las ermitas', 'type' => 'activity', 'order' => 8]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d1->id, 'time' => null, 'title' => 'Hacienda Cachigaga', 'description' => 'Degustación de la Shacta, bebida típica de Huánuco', 'type' => 'activity', 'order' => 9]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d1->id, 'time' => null, 'title' => 'Casa de la Perricholi', 'description' => 'Ubicada en el Distrito de Tomayquichua', 'type' => 'activity', 'order' => 10]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d1->id, 'time' => null, 'title' => 'Casa Hacienda Andabamba', 'description' => 'Considerada la cuna de la danza de los Negritos de Huánuco', 'type' => 'activity', 'order' => 11]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d1->id, 'time' => '06:30', 'title' => 'Retorno a Huánuco', 'description' => 'Fin del día 1', 'type' => 'transport', 'order' => 12]);

        $it1d2 = ItineraryDay::create(['trip_id' => $viaje1->id, 'day_number' => 2, 'date' => null, 'title' => 'Parque Nacional Tingo María']);
        ItineraryActivity::create(['itinerary_day_id' => $it1d2->id, 'time' => '05:30', 'title' => 'Salida a Tingo María', 'description' => 'Inicio del recorrido hacia Tingo María', 'type' => 'transport', 'order' => 1]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d2->id, 'time' => null, 'title' => 'Túnel de Carpish', 'description' => 'Visita al túnel', 'type' => 'activity', 'order' => 2]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d2->id, 'time' => null, 'title' => 'Desayuno con miradores', 'description' => 'Fotografía en los miradores', 'type' => 'food', 'order' => 3]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d2->id, 'time' => null, 'title' => 'Balneario Cueva de las Pavas', 'description' => 'Visita al balneario', 'type' => 'activity', 'order' => 4]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d2->id, 'time' => null, 'title' => 'Catarata Santa Carmen', 'description' => 'Visita a la catarata', 'type' => 'activity', 'order' => 5]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d2->id, 'time' => null, 'title' => 'Cueva de las Lechuzas', 'description' => 'Visita a la cueva', 'type' => 'activity', 'order' => 6]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d2->id, 'time' => null, 'title' => 'Mirador de Jacintillo', 'description' => 'Vista panorámica', 'type' => 'activity', 'order' => 7]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d2->id, 'time' => null, 'title' => 'Almuerzo en Monte Prado', 'description' => 'Con piscina incluida', 'type' => 'food', 'order' => 8]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d2->id, 'time' => null, 'title' => 'Mirador de la Bella Durmiente', 'description' => 'Vista panorámica de la montaña con forma de mujer acostada', 'type' => 'activity', 'order' => 9]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d2->id, 'time' => null, 'title' => 'Plaza de Tingo María', 'description' => 'Visita a la plaza principal', 'type' => 'activity', 'order' => 10]);
        ItineraryActivity::create(['itinerary_day_id' => $it1d2->id, 'time' => '08:30', 'title' => 'Retorno a Huánuco', 'description' => 'Fin del servicio', 'type' => 'transport', 'order' => 11]);

        // ===== PROGRAMA 2: Huánuco + Pichgacocha 2D/1N =====
        $prog2 = Program::create([
            'name' => 'Huánuco y Pichgacocha 2D/1N',
            'slug' => 'huanuco-pichgacocha-2d1n',
            'trip_category_id' => $categoriaNaturaleza->id,
            'description' => 'Explora las 5 lagunas de Pichgacocha en un trekking de altura. Conecta con la naturaleza y disfruta de paisajes únicos.',
            'duration_days' => 2,
            'age_range' => '12-99',
            'is_active' => true,
        ]);

        $viaje2 = Trip::create([
            'reference' => 'C003-2025',
            'name' => 'Huánuco + Pichgacocha 2D/1N',
            'slug' => 'huanuco-pichgacocha-2d1n',
            'trip_category_id' => $categoriaNaturaleza->id,
            'destination' => 'Huánuco y Pichgacocha (5 Lagunas), Perú',
            'start_date' => '2026-01-15',
            'end_date' => '2026-12-20',
            'description' => 'Trekking a las 5 lagunas de Pichgacocha (3700 - 4500 msnm) más el tour tradicional por Huánuco. Ideal para amantes del trekking y la naturaleza. Precio especial por persona: S/235.',
            'image' => null,
            'status' => 'on_sale',
            'total_spots' => 30,
            'occupied_spots' => 0,
        ]);

        $precio2 = PricingGroup::create(['trip_id' => $viaje2->id, 'name' => 'General', 'is_active' => true]);
        PricingInstallment::create(['pricing_group_id' => $precio2->id, 'name' => 'Pago único', 'due_date' => '2026-01-01', 'amount' => 235.00, 'order' => 1]);

        $it2d1 = ItineraryDay::create(['trip_id' => $viaje2->id, 'day_number' => 1, 'date' => null, 'title' => 'Full Day Huánuco Tradicional']);
        ItineraryActivity::create(['itinerary_day_id' => $it2d1->id, 'time' => '11:00', 'title' => 'Inicio del recorrido', 'description' => 'Salida desde Huánuco', 'type' => 'transport', 'order' => 1]);
        ItineraryActivity::create(['itinerary_day_id' => $it2d1->id, 'time' => null, 'title' => 'Tour por Huánuco', 'description' => 'Plaza de Armas, Catedral, Iglesia San Sebastián, Puente Calicanto, Kotosh, Almuerzo Regional, Ermitas, Hacienda Cachigaga, Casa de la Perricholi, Casa Hacienda Andabamba', 'type' => 'activity', 'order' => 2]);
        ItineraryActivity::create(['itinerary_day_id' => $it2d1->id, 'time' => '06:30', 'title' => 'Retorno a Huánuco', 'description' => 'Fin del día 1', 'type' => 'transport', 'order' => 3]);

        $it2d2 = ItineraryDay::create(['trip_id' => $viaje2->id, 'day_number' => 2, 'date' => null, 'title' => 'Pichgacocha (5 Lagunas)']);
        ItineraryActivity::create(['itinerary_day_id' => $it2d2->id, 'time' => '08:30', 'title' => 'Salida desde Huánuco', 'description' => 'Rumbo a las 5 Lagunas de Pichgacocha', 'type' => 'transport', 'order' => 1]);
        ItineraryActivity::create(['itinerary_day_id' => $it2d2->id, 'time' => null, 'title' => 'Trekking 3 horas', 'description' => 'Desde los 3700 msnm hasta los 4500 msnm. Las lagunas se conectan una a otra en forma sucesiva por riachuelos formando hermosas cascadas.', 'type' => 'activity', 'important_notes' => 'Llevar ropa abrigadora, zapatos de trekking, agua y snacks. La altura puede causar mal de altura.', 'order' => 2]);
        ItineraryActivity::create(['itinerary_day_id' => $it2d2->id, 'time' => null, 'title' => 'Avistamiento de fauna', 'description' => 'Es posible observar: perdiz, pato silvestre, vizcacha, venado o taruca, cuy silvestre y trucha', 'type' => 'activity', 'order' => 3]);
        ItineraryActivity::create(['itinerary_day_id' => $it2d2->id, 'time' => null, 'title' => 'Flora y paisajes', 'description' => 'Flores silvestres: margaritas, cartuchos, cresta de gallo, líquenes y musgo. Plantas medicinales como el ichu y la champa', 'type' => 'activity', 'order' => 4]);
        ItineraryActivity::create(['itinerary_day_id' => $it2d2->id, 'time' => '04:30', 'title' => 'Retorno a Huánuco', 'description' => 'Fin del servicio', 'type' => 'transport', 'order' => 5]);

        // ===== PROGRAMA 3: Huánuco + Tingo María + Pichgacocha 3D/2N =====
        $prog3 = Program::create([
            'name' => 'Huánuco, Tingo María y Pichgacocha 3D/2N',
            'slug' => 'huanuco-tingo-pichgacocha-3d2n',
            'trip_category_id' => $categoriaAventura->id,
            'description' => 'El paquete completo: ciudad, selva y lagunas de altura. Una experiencia integral de Huánuco.',
            'duration_days' => 3,
            'age_range' => '10-99',
            'is_active' => true,
        ]);

        $viaje3 = Trip::create([
            'reference' => 'C004-2025',
            'name' => 'Huánuco + Tingo María + Pichgacocha 3D/2N',
            'slug' => 'huanuco-tingo-pichgacocha-3d2n',
            'trip_category_id' => $categoriaAventura->id,
            'destination' => 'Huánuco, Tingo María y Pichgacocha, Perú',
            'start_date' => '2026-01-15',
            'end_date' => '2026-12-20',
            'description' => 'Tres días explorando lo mejor de Huánuco: la ciudad histórica, el Parque Nacional Tingo María y las 5 lagunas de Pichgacocha. Hospedaje incluido.',
            'image' => null,
            'status' => 'on_sale',
            'total_spots' => 30,
            'occupied_spots' => 0,
        ]);

        $precio3 = PricingGroup::create(['trip_id' => $viaje3->id, 'name' => 'General', 'is_active' => true]);
        PricingInstallment::create(['pricing_group_id' => $precio3->id, 'name' => 'Reserva', 'due_date' => '2026-01-01', 'amount' => 100.00, 'order' => 1]);
        PricingInstallment::create(['pricing_group_id' => $precio3->id, 'name' => 'Saldo restante', 'due_date' => '2026-01-15', 'amount' => 0.00, 'order' => 2]);

        $hotelReal = Accommodation::create(['trip_id' => $viaje3->id, 'name' => 'Real Hotel', 'stars' => 3, 'location' => 'Céntrico - Huánuco', 'image' => null, 'link' => null]);
        Room::create(['accommodation_id' => $hotelReal->id, 'room_number' => 'Doble', 'type' => 'Doble', 'capacity' => 2]);
        Room::create(['accommodation_id' => $hotelReal->id, 'room_number' => 'Triple', 'type' => 'Triple', 'capacity' => 3]);
        Room::create(['accommodation_id' => $hotelReal->id, 'room_number' => 'Múltiple', 'type' => 'Compartida', 'capacity' => 4]);

        $hotelCalicanto = Accommodation::create(['trip_id' => $viaje3->id, 'name' => 'Real Calicanto', 'stars' => 3, 'location' => '3 cuadras de la Plaza - Huánuco', 'image' => null, 'link' => null]);
        Room::create(['accommodation_id' => $hotelCalicanto->id, 'room_number' => 'Doble', 'type' => 'Doble', 'capacity' => 2]);
        Room::create(['accommodation_id' => $hotelCalicanto->id, 'room_number' => 'Triple', 'type' => 'Triple', 'capacity' => 3]);

        $hotelKiswar = Accommodation::create(['trip_id' => $viaje3->id, 'name' => 'Hotel Kiswar', 'stars' => 2, 'location' => '3 cuadras de la Plaza - Huánuco', 'image' => null, 'link' => null]);
        Room::create(['accommodation_id' => $hotelKiswar->id, 'room_number' => 'Doble', 'type' => 'Doble', 'capacity' => 2]);
        Room::create(['accommodation_id' => $hotelKiswar->id, 'room_number' => 'Triple', 'type' => 'Triple', 'capacity' => 3]);

        $it3d1 = ItineraryDay::create(['trip_id' => $viaje3->id, 'day_number' => 1, 'date' => null, 'title' => 'Full Day Huánuco Tradicional']);
        ItineraryActivity::create(['itinerary_day_id' => $it3d1->id, 'time' => '11:00', 'title' => 'Inicio del recorrido', 'description' => 'Mismo itinerario que el Día 1 del programa 2D/1N', 'type' => 'transport', 'order' => 1]);

        $it3d2 = ItineraryDay::create(['trip_id' => $viaje3->id, 'day_number' => 2, 'date' => null, 'title' => 'Parque Nacional Tingo María']);
        ItineraryActivity::create(['itinerary_day_id' => $it3d2->id, 'time' => '05:30', 'title' => 'Salida a Tingo María', 'description' => 'Mismo itinerario que el Día 2 del programa 2D/1N', 'type' => 'transport', 'order' => 1]);

        $it3d3 = ItineraryDay::create(['trip_id' => $viaje3->id, 'day_number' => 3, 'date' => null, 'title' => 'Pichgacocha (5 Lagunas)']);
        ItineraryActivity::create(['itinerary_day_id' => $it3d3->id, 'time' => '08:30', 'title' => 'Salida a Pichgacocha', 'description' => 'Trekking a las 5 lagunas (3700 - 4500 msnm)', 'type' => 'activity', 'order' => 1]);
        ItineraryActivity::create(['itinerary_day_id' => $it3d3->id, 'time' => '04:30', 'title' => 'Retorno a Huánuco', 'description' => 'Fin del servicio', 'type' => 'transport', 'order' => 2]);

        // ===== PROGRAMA 4: Huánuco + Tingo María + Mancapozo 4D/3N =====
        $prog4 = Program::create([
            'name' => 'Huánuco y sus Encantos 4D/3N',
            'slug' => 'huanuco-sus-encantos-4d3n',
            'trip_category_id' => $categoriaCultural->id,
            'description' => 'El tour más completo: ciudad histórica, selva, lagunas y la histórica Hacienda Shismay.',
            'duration_days' => 4,
            'age_range' => '10-99',
            'is_active' => true,
        ]);

        $viaje4 = Trip::create([
            'reference' => 'C005-2025',
            'name' => 'Huánuco y sus Encantos 4D/3N',
            'slug' => 'huanuco-sus-encantos-4d3n',
            'trip_category_id' => $categoriaCultural->id,
            'destination' => 'Huánuco, Tingo María y Mancapozo, Perú',
            'start_date' => '2026-01-15',
            'end_date' => '2026-12-20',
            'description' => 'Cuatro días para descubrir los encantos de Huánuco: ciudad histórica, Parque Nacional Tingo María y la Laguna Mancapozo con la Casa Hacienda Shismay del ex presidente Manuel Gonzales Prada.',
            'image' => null,
            'status' => 'on_sale',
            'total_spots' => 30,
            'occupied_spots' => 0,
        ]);

        $precio4 = PricingGroup::create(['trip_id' => $viaje4->id, 'name' => 'General', 'is_active' => true]);
        PricingInstallment::create(['pricing_group_id' => $precio4->id, 'name' => 'Reserva', 'due_date' => '2026-01-01', 'amount' => 150.00, 'order' => 1]);
        PricingInstallment::create(['pricing_group_id' => $precio4->id, 'name' => 'Saldo restante', 'due_date' => '2026-01-15', 'amount' => 0.00, 'order' => 2]);

        $it4d1 = ItineraryDay::create(['trip_id' => $viaje4->id, 'day_number' => 1, 'date' => null, 'title' => 'Full Day Huánuco Tradicional']);
        ItineraryActivity::create(['itinerary_day_id' => $it4d1->id, 'time' => '11:00', 'title' => 'Inicio del recorrido', 'description' => 'Tour tradicional por Huánuco', 'type' => 'transport', 'order' => 1]);

        $it4d2 = ItineraryDay::create(['trip_id' => $viaje4->id, 'day_number' => 2, 'date' => null, 'title' => 'Parque Nacional Tingo María']);
        ItineraryActivity::create(['itinerary_day_id' => $it4d2->id, 'time' => '05:30', 'title' => 'Salida a Tingo María', 'description' => 'Tour por el Parque Nacional Tingo María', 'type' => 'transport', 'order' => 1]);

        $it4d3 = ItineraryDay::create(['trip_id' => $viaje4->id, 'day_number' => 3, 'date' => null, 'title' => 'Mancapozo y Hacienda Shismay']);
        ItineraryActivity::create(['itinerary_day_id' => $it4d3->id, 'time' => '08:30', 'title' => 'Salida desde Huánuco', 'description' => 'Rumbo a la Casa Hacienda de Shismay del ex presidente del Perú, Manuel Gonzales Prada', 'type' => 'transport', 'order' => 1]);
        ItineraryActivity::create(['itinerary_day_id' => $it4d3->id, 'time' => null, 'title' => 'Casa Hacienda Shismay', 'description' => 'Ubicada a 2850 msnm en la comunidad campesina de San Sebastián de Shismay, margen izquierda de la microcuenca de Mancapozo (afluente del Huallaga), al este del distrito de Amarilis. Ocupa 3500 hectáreas de terreno con clima templado.', 'type' => 'activity', 'order' => 2]);
        ItineraryActivity::create(['itinerary_day_id' => $it4d3->id, 'time' => null, 'title' => 'Laguna Mancapozo', 'description' => 'Visita a la laguna', 'type' => 'activity', 'order' => 3]);
        ItineraryActivity::create(['itinerary_day_id' => $it4d3->id, 'time' => '04:30', 'title' => 'Retorno a Huánuco', 'description' => 'Fin del servicio', 'type' => 'transport', 'order' => 4]);

        // Bus compartido para los viajes
        foreach ([$viaje1, $viaje2, $viaje3, $viaje4] as $t) {
            $b = Bus::create(['trip_id' => $t->id, 'name' => 'Bus Principal', 'total_seats' => 40, 'rows' => 10, 'columns' => 4]);
            for ($row = 1; $row <= 10; $row++) {
                for ($col = 1; $col <= 4; $col++) {
                    BusSeat::create(['bus_id' => $b->id, 'seat_number' => "{$row}{$col}", 'row' => $row, 'column' => $col, 'is_occupied' => false]);
                }
            }
        }

        // Viajeros demo
        $traveler = Traveler::create([
            'first_name' => 'Carlos',
            'last_name' => 'García Pérez',
            'dni' => '12345678',
            'birth_date' => '2008-05-12',
            'sex' => 'male',
            'email' => 'carlos.garcia@email.com',
            'phone' => '51988123456',
        ]);

        $traveler2 = Traveler::create([
            'first_name' => 'María',
            'last_name' => 'López Torres',
            'dni' => '87654321',
            'birth_date' => '2009-11-23',
            'sex' => 'female',
            'email' => 'maria.lopez@email.com',
            'phone' => '51988765432',
        ]);

        TripBooking::create([
            'trip_id' => $viaje1->id,
            'traveler_id' => $traveler->id,
            'payment_status' => 'pending',
            'booking_status' => 'confirmed',
            'document_status' => 'pending',
            'amount_paid' => 0,
        ]);

        $blogCategoria = BlogCategory::create(['name' => 'Consejos de Viaje', 'slug' => 'consejos-viaje', 'description' => 'Consejos útiles para viajeros', 'is_active' => true]);
        BlogCategory::create(['name' => 'Destinos', 'slug' => 'destinos', 'description' => 'Información sobre destinos', 'is_active' => true]);

        BlogPost::create([
            'blog_category_id' => $blogCategoria->id,
            'title' => 'Consejos para viajes escolares seguros',
            'slug' => 'consejos-viajes-escolares-seguros',
            'excerpt' => 'Todo lo que necesitas saber para organizar un viaje escolar seguro y exitoso.',
            'body' => '<p>Organizar un viaje escolar requiere una planificación cuidadosa. Aquí te compartimos los mejores consejos para garantizar una experiencia segura y educativa.</p><h3>1. Documentación en regla</h3><p>Asegúrate de que todos los estudiantes tengan su documentación al día: DNI, autorización de padres, ficha médica y seguro de viaje.</p><h3>2. Comunicación constante</h3><p>Mantén una comunicación fluida con los padres durante todo el viaje. Comparte el itinerario y establece canales de emergencia.</p><h3>3. Grupos reducidos</h3><p>Divide a los estudiantes en grupos pequeños con un responsable asignado para facilitar la supervisión.</p>',
            'image' => null,
            'author' => 'Admin Young Travel',
            'status' => 'published',
            'published_at' => now(),
        ]);

        BlogPost::create([
            'blog_category_id' => $blogCategoria->id,
            'title' => 'Beneficios de los viajes educativos',
            'slug' => 'beneficios-viajes-educativos',
            'excerpt' => 'Descubre cómo los viajes educativos impactan positivamente en el desarrollo de los estudiantes.',
            'body' => '<p>Los viajes educativos son mucho más que una excursión. Representan una oportunidad única de aprendizaje experiencial que complementa la formación académica.</p><h3>Desarrollo personal</h3><p>Los estudiantes ganan independencia, confianza y habilidades sociales al interactuar en entornos nuevos.</p><h3>Aprendizaje vivencial</h3><p>La experiencia directa con otras culturas y entornos naturales refuerza los contenidos aprendidos en el aula.</p>',
            'image' => null,
            'author' => 'Admin Young Travel',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $faqs = [
            ['¿Quiénes son Young Travel?', 'Somos una agencia de viajes peruana especializada en turismo responsable y experiencias educativas con más de 10 años de experiencia. Ofrecemos viajes a medida para escuelas, aventureros, grupos culturales y empresas.', 1],
            ['¿Qué destinos ofrecen?', 'Actualmente operamos en la región Huánuco y sus alrededores: ciudad de Huánuco, Parque Nacional Tingo María, laguna Mancapozo, y la ruta de trekking a las 5 Lagunas de Pichgacocha. También organizamos expediciones personalizadas a otros destinos del Perú.', 2],
            ['¿Qué tipos de viaje organizan?', 'Ofrecemos viajes educativos para colegios, expediciones de aventura (trekking, camping), viajes culturales con enfoque histórico, y programas corporativos de team building. Todos nuestros programas incluyen seguro de viaje y guías locales certificados.', 3],
            ['¿Cómo puedo reservar un viaje?', 'Puedes inscribirte directamente desde la ficha de cada viaje en nuestra web haciendo clic en "Inscribirse". El proceso es 100% online: seleccionas fecha, número de plazas, ingresas tus datos y confirmas con el primer pago.', 4],
            ['¿Qué métodos de pago aceptan?', 'Trabajamos con pagos fraccionados. El primer pago confirma tu reserva y puedes completar el saldo en cuotas según el plan de cada viaje. Los pagos se gestionan de forma segura a través de nuestra plataforma. Contáctanos para conocer las opciones disponibles.', 5],
            ['¿Puedo cancelar o modificar mi reserva?', 'Sí, las cancelaciones y modificaciones están sujetas a nuestra política de cancelación. Te recomendamos revisar los términos al momento de la reserva. Para cualquier cambio, escríbenos a reservas@youngtravel.online.', 6],
            ['¿Ofrecen descuentos para grupos?', 'Sí, ofrecemos tarifas especiales para grupos escolares, instituciones educativas y empresas. Contáctanos para solicitar una propuesta personalizada sin compromiso.', 7],
            ['¿Qué incluye el precio del viaje?', 'Cada viaje incluye: guía local certificado, seguro de asistencia médica y responsabilidad civil, transporte durante el itinerario, almuerzos según el programa, y alojamiento cuando aplica. Los detalles específicos están en la ficha de cada viaje.', 8],
            ['¿Qué nivel de dificultad tienen los trekkings?', 'Nuestros trekkings tienen dificultad moderada. La ruta a las 5 Lagunas de Pichgacocha alcanza los 4500 msnm, por lo que recomendamos estar en buen estado físico y contar con aclimatación previa. Proporcionamos recomendaciones detalladas antes del viaje.', 9],
            ['¿Qué debo llevar a un viaje?', 'Recomendamos: ropa cómoda y abrigadora, zapatos de trekking, bloqueador solar, repelente de insectos, linterna, cámara fotográfica y botella de agua reutilizable. Al inscribirte recibirás una lista detallada según el tipo de viaje.', 10],
            ['¿El seguro de viaje está incluido?', 'Sí, todos nuestros viajes incluyen seguro de asistencia médica y responsabilidad civil. Viaja tranquilo sabiendo que estás protegido durante toda la experiencia.', 11],
            ['¿Cómo puedo contactarlos en caso de emergencia?', 'Contamos con soporte 24/7 durante todos los viajes. Puedes contactarnos por WhatsApp al número que recibirás al confirmar tu reserva, o escribirnos a reservas@youngtravel.online.', 12],
            ['¿Cómo puedo dejar una reseña o sugerencia?', 'Valoramos tu opinión. Puedes escribirnos a reservas@youngtravel.online o dejar tu reseña en nuestras redes sociales. Tu feedback nos ayuda a mejorar cada día.', 13],
        ];
        foreach ($faqs as $faq) {
            Faq::create(['question' => $faq[0], 'answer' => $faq[1], 'order' => $faq[2], 'is_active' => true]);
        }

        Service::create(['name' => 'Viajes Escolares', 'slug' => 'viajes-escolares', 'description' => 'Programas educativos diseñados para colegios, con itinerarios pedagógicos y supervisión permanente.', 'icon' => 'fa-school', 'is_active' => true, 'order' => 1]);
        Service::create(['name' => 'Viajes Grupales', 'slug' => 'viajes-grupales', 'description' => 'Experiencias personalizadas para grupos organizados: clubs, asociaciones y empresas.', 'icon' => 'fa-users', 'is_active' => true, 'order' => 2]);

        Setting::set('hero_title', 'Young Travel');
        Setting::set('hero_subtitle', 'Descubre Huánuco y sus encantos. Experiencias turísticas únicas e inolvidables.');
        Setting::set('about_intro', 'Somos profesionales dedicados al sector turismo, con formación académica y licenciatura en ciencias administrativas, turismo y hotelería. Nuestro compromiso es ofrecer un servicio de excelencia, promoviendo un turismo responsable, seguro y de calidad.');
        Setting::set('mission', 'Brindar una atención personalizada que permita a cada visitante vivir una experiencia única e inolvidable. Contamos con un equipo altamente capacitado en el área de guiado turístico y atención al cliente, comprometido con el bienestar y la satisfacción de nuestros pasajeros.');
        Setting::set('vision', 'Ser una empresa de turismo reconocida a nivel nacional e internacional por la excelencia de nuestro servicio, la calidad de nuestra atención y el compromiso de nuestro equipo humano. Aspiramos a consolidar una red de aliados estratégicos y profesionales calificados en cada región, que nos permita ofrecer experiencias turísticas seguras, responsables e inolvidables, contribuyendo al desarrollo sostenible del turismo y generando la confianza de nuestros clientes.');
        Setting::set('cta_text', '¿Listo para tu próxima aventura?');
        Setting::set('cta_button', 'Explorar Viajes');
        Setting::set('footer_copyright', '© ' . date('Y') . ' Young Travel. Todos los derechos reservados.');
        Setting::set('blog_enabled', 'true');
        Setting::set('faq_enabled', 'true');
        Setting::set('booking_enabled', 'true');
        Setting::set('services_enabled', 'true');
        Setting::set('phone_display', '+51 962 123 575');
        Setting::set('email_display', 'reservas@youngtravel.online');
        Setting::set('location', 'Jr. José Olaya 210, Huánuco, Perú');

        $recordatorio = NotificationTemplate::create([
            'name' => 'Recordatorio de pago',
            'slug' => 'payment_reminder',
            'subject' => 'Recordatorio de pago - {{viaje}}',
            'body' => 'Hola {{cliente}}, te recordamos que el pago de "{{cuota}}" vence el {{fecha_vencimiento}}. Monto: S/{{monto}}.',
            'channels' => '["email","whatsapp"]',
        ]);

        $documentos = NotificationTemplate::create([
            'name' => 'Solicitud de documentos',
            'slug' => 'document_request',
            'subject' => 'Documentos pendientes - {{viaje}}',
            'body' => 'Hola {{cliente}}, faltan documentos para tu viaje {{viaje}}: {{documentos_faltantes}}. Por favor entrégalos antes del {{fecha_limite}}.',
            'channels' => '["email"]',
        ]);

        $previo = NotificationTemplate::create([
            'name' => 'Información pre-viaje',
            'slug' => 'pre_trip_info',
            'subject' => 'Información importante - {{viaje}}',
            'body' => 'Hola {{cliente}}, tu viaje {{viaje}} comienza en {{dias_restantes}} días. Prepara tu equipaje y revisa las recomendaciones adjuntas.',
            'channels' => '["email","whatsapp"]',
        ]);

        $post = NotificationTemplate::create([
            'name' => 'Encuesta post-viaje',
            'slug' => 'post_trip_survey',
            'subject' => '¿Cómo fue tu experiencia? - {{viaje}}',
            'body' => 'Hola {{cliente}}, esperamos que hayas disfrutado tu viaje {{viaje}}. Cuéntanos tu experiencia respondiendo esta breve encuesta.',
            'channels' => '["email"]',
        ]);

        $followup = NotificationTemplate::create([
            'name' => 'Seguimiento lead',
            'slug' => 'lead_followup',
            'subject' => '¿Sigue interesado? - {{viaje}}',
            'body' => 'Hola {{cliente}}, vimos que te interesaste en {{viaje}}. ¿Te gustaría recibir más información o resolver alguna duda?',
            'channels' => '["email","whatsapp"]',
        ]);

        NotificationRule::create([
            'notification_template_id' => $recordatorio->id,
            'event' => 'payment_reminder',
            'trigger_condition' => '{"days_before_due": 7, "payment_status": "pending"}',
            'channel' => 'email',
            'is_active' => true,
        ]);

        NotificationRule::create([
            'notification_template_id' => $recordatorio->id,
            'event' => 'payment_reminder',
            'trigger_condition' => '{"days_before_due": 3, "payment_status": "pending"}',
            'channel' => 'whatsapp',
            'is_active' => true,
        ]);

        NotificationRule::create([
            'notification_template_id' => $documentos->id,
            'event' => 'document_request',
            'trigger_condition' => '{"days_before_trip": 30, "document_status": "pending"}',
            'channel' => 'email',
            'is_active' => true,
        ]);

        NotificationRule::create([
            'notification_template_id' => $previo->id,
            'event' => 'pre_trip_info',
            'trigger_condition' => '{"days_before_trip": 7}',
            'channel' => 'email',
            'is_active' => true,
        ]);

        NotificationRule::create([
            'notification_template_id' => $previo->id,
            'event' => 'pre_trip_info',
            'trigger_condition' => '{"days_before_trip": 1}',
            'channel' => 'whatsapp',
            'is_active' => true,
        ]);

        NotificationRule::create([
            'notification_template_id' => $post->id,
            'event' => 'post_trip_survey',
            'trigger_condition' => '{"days_after_trip": 1}',
            'channel' => 'email',
            'is_active' => true,
        ]);

        NotificationRule::create([
            'notification_template_id' => $followup->id,
            'event' => 'lead_followup',
            'trigger_condition' => '{"days_without_contact": 7}',
            'channel' => 'email',
            'is_active' => true,
        ]);
    }
}
