<?php
/*
This is a user-facing page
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
?>

<style>
                            body {
                                font-family: Arial, sans-serif;
                                margin: 0;
                                padding: 0;
                                background-color: #f8f9fa;
                            }
                            .container {
                                max-width: 600px;
                                margin: 20px auto;
                                background: #ffffff;
                                border-radius: 8px;
                                overflow: hidden;
                                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                            }
                            .header {
                                background-color: #007bff; /* Color principal */
                                padding: 20px;
                                text-align: center;
                                color: white;
                            }
                            .content {
                                padding: 20px;
                                color: #333;
                                line-height: 1.6;
                            }
                            .password-box {
                                font-size: 24px;
                                font-weight: bold;
                                color: #ffffff;
                                background-color: #007bff; /* Azul Bootstrap */
                                padding: 10px;
                                text-align: center;
                                border-radius: 5px;
                                margin: 20px 0;
                            }
                            .button-container {
                                text-align: center;
                                margin-top: 20px;
                            }
                            .button {
                                display: inline-block;
                                padding: 10px 20px;
                                font-size: 16px;
                                color: #ffffff !important; /* Texto blanco */
                                background-color: #28a745; /* Verde Bootstrap */
                                text-decoration: none;
                                border-radius: 5px;
                            }
                            .button:hover {
                                background-color: #218838; /* Verde más oscuro al pasar el mouse */
                            }
                            .footer {
                                background-color: #f1f1f1;
                                padding: 10px;
                                text-align: center;
                                font-size: 12px;
                                color: #666;
                            }
                        </style>

                          <div class="container">
                            <div class="header">
                                <h1>Escuela de Teatro de Bahía Blanca</h1>
                            </div>
                            <div class="content">
                                <h2>¡Bienvenido/a!</h2>
                                <p>Has creado un usuario correctamente..</p>
                                <p>Se le ha enviado al alumno correspondiente un correo electrónico con una contraseña generada de forma aleatoria.</p>                                
                                <p>De esta forma podrá acceder al sistema usando su DNI y dicha contraseña.</p>                                
                            </div>
                            <div class="button-container">
                                <a href="../../etbb/php/crear_usuario.php" class="button">Volver a "Crear Usuaio"</a>
                            </div>
                            <div class="footer">
                                © 2024 Escuela de Teatro de Bahía Blanca. Todos los derechos reservados.
                            </div>
                        </div>

