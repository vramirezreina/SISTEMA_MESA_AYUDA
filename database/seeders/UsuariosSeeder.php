<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UsuariosSeeder extends Seeder
{
    public function run()
    {
        $role = Role::firstOrCreate(['name' => 'Usuario']);

        $usuarios = [
            [ 'name' => 'Alba Lorena Castro Naranjo', 'email' => 'alba.castro@infihuila.gov.co', 'password' => Hash::make('12345678'), ],
            [ 'name' => 'Alexander Bautista Mejía', 'email' => 'alexander.bautista@infihuila.gov.co', 'password' => Hash::make('12345678'), ],
            [ 'name' => 'Alvis Lorena Méndez Falla', 'email' => 'alvis.mendez@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Anyi Katherine Rivera Santamaria', 'email' => 'anyi.rivera@infihuila.gov.co', 'password' => Hash::make('12345678'), ],
            [ 'name' => 'Arileny Suarez', 'email' => 'arileny.suarez@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Carol Elizabeth Salazar España', 'email' => 'carol.salazar@infihuila.gov.co', 'password' => Hash::make('12345678'), ],
            [ 'name' => 'Contratación', 'email' => 'contratacion@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Dámaris Figueroa Oviedo', 'email' => 'damaris.figueroa@infihuila.gov.co', 'password' => Hash::make('12345678'), ],
            [ 'name' => 'Daniela Eugenia Santofimio Perdomo', 'email' => 'daniela.santofimio@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Daniela Gómez Pisso', 'email' => 'daniela.gomez@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Diego Mauricio Quigua Vargas', 'email' => 'infihuilacomunicaciones@infihuila.gov.co', 'password' => Hash::make('12345678'), ],
            [ 'name' => 'Elias Ricardo Barreto Nocua', 'email' => 'elias.barreto@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Emir Dussán Ramírez', 'email' => 'emir.dussan@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Erika Manchola', 'email' => 'erika.manchola@infihuila.gov.co', 'password' => Hash::make('12345678'), ],
            [ 'name' => 'Esperanza Herrera', 'email' => 'esperanza.herrera@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Francisco Javier Clavijo Mosquera', 'email' => 'francisco.clavijo@infihuila.gov.co', 'password' => Hash::make('12345678'), ],
            [ 'name' => 'Gustavo Adolfo Ramírez Garrido', 'email' => 'gustavo.ramirez@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Hernando Agusto Cuellar Cuellar', 'email' => 'hernando.cuellar@infihuila.gov.co', 'password' => Hash::make('12345678'), ],
            [ 'name' => 'Hugo Alberto Llanos Pabón', 'email' => 'hugo.llanos@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Idelber Pabón López', 'email' => 'idelber.pabon@infihuila.gov.co', 'password' => Hash::make('12345678'), ],
            [ 'name' => 'Ingrid Paola Cuellar Lozano', 'email' => 'ingrid.cuellar@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'James Parra Duran', 'email' => 'james.parra@infihuila.gov.co', 'password' => Hash::make('12345678'), ],
            [ 'name' => 'Jesús Mendez Artunduaga', 'email' => 'jesus.mendez@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Juan Esteban Dueñas Lozano', 'email' => 'juan.duenas@infihuila.gov.co', 'password' => Hash::make('12345678'), ],
            [ 'name' => 'Juan Pablo Valencia Trujillo', 'email' => 'juan.valencia@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Karen Viviana Santiago Cuellar', 'email' => 'karen.santiago@infihuila.gov.co', 'password' => Hash::make('12345678'), ],
            [ 'name' => 'Laura Nathalia Quintero Quintero', 'email' => 'laura.quintero@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Laura Sofia Jiménez Figueroa', 'email' => 'laura.jimenez@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Ligia Marcela Bonilla Salas', 'email' => 'ligia.bonilla@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Lina María Salas Mendoza', 'email' => 'lina.salas@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Lizeth Natalia Ibañez Perez', 'email' => 'lizeth.ibanez@infihuila.gov.co', 'password' => Hash::make('12345678'),],
             [ 'name' => 'Luis Henrry Cabrera Plazas', 'email' => 'luis.cabrera@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Luis Eduardo Restrepo', 'email' => 'luis.restrepo@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Luz Mery Pinilla Valero', 'email' => 'luz.pinilla@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'María del Socorro González Vargas', 'email' => 'maria.gonzalez@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'María Jose Diaz Osorio', 'email' => 'maria.diaz@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Mireya Murcia', 'email' => 'mireya.murcia@infihuila.gov.co', 'password' => Hash::make('12345678'),],
             [ 'name' => 'Oscar Oriol Toledo Laiseca', 'email' => 'oscar.toledo@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Pedro Andrés López Gómez', 'email' => 'pedro.lopez@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Ruby Conde', 'email' => 'ruby.conde@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Sebastian Zuluaga Durango', 'email' => 'sebastian.zuluaga@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'Talento Humano', 'email' => 'talentohumano@infihuila.gov.co', 'password' => Hash::make('12345678'),],
             [ 'name' => 'Valentina Ramirez Reina', 'email' => 'valentina.ramirez@infihuila.gov.co', 'password' => Hash::make('12345678'),],
            [ 'name' => 'William Rene Cedeño Collazos', 'email' => 'william.cedeno@infihuila.gov.co', 'password' => Hash::make('12345678'),],
           
        ];

        foreach ($usuarios as $usuario) {
            $user = User::firstOrCreate(['email' => $usuario['email']], $usuario);
            $user->assignRole($role);
        }
    }
}
