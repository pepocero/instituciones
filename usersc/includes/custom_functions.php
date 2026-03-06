<?php
/*
UserSpice 5
An Open Source PHP User Management System
by the UserSpice Team at http://UserSpice.com

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 3 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program.  If not, see <http://www.gnu.org/licenses/>.
*/

//Put your custom functions in this file and they will be automatically included.

//bold("<br><br>custom helpers included");

/**
 * Devuelve el institucion_id del usuario logueado.
 * - Usuario logueado: $user->data()->institucion_id (varios usuarios pueden tener el mismo).
 * - Demo/no logueado: 0 (solo lectura sobre datos de institucion_id=1).
 */
if (!function_exists('getInstitucionId')) {
    function getInstitucionId() {
        global $user;
        if (isset($user) && $user->isLoggedIn()) {
            return (int)($user->data()->institucion_id ?? 1);
        }
        return 0;
    }
}

/**
 * Para consultas SELECT: si institucion_id es 0 (demo), devuelve 1 para mostrar datos.
 * Para INSERT/UPDATE/DELETE: usar getInstitucionId() y rechazar si es 0.
 */
if (!function_exists('getInstitucionIdForRead')) {
    function getInstitucionIdForRead() {
        $id = getInstitucionId();
        return $id === 0 ? 1 : $id;
    }
}
