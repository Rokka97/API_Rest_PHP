# Instrucciones para importar el archivo `RadarEventosDB.SQL`

Este archivo contiene la estructura y los datos necesarios para la base de datos de la API.

## Pasos para importar el archivo

1. **Abra phpMyAdmin**  
    Ingrese a phpMyAdmin desde su navegador (por ejemplo: http://localhost/phpmyadmin).

2. **Cree una nueva base de datos**  
    - Haga clic en "Nueva".
    - Ingrese el nombre de la base de datos (`RadarEventosDB`).
    - Seleccione el cotejamiento (`utf8_general_ci`).
    - Haga clic en "Crear".

3. **Importe el archivo SQL**  
    - Seleccione la base de datos recién creada en el panel izquierdo.
    - Haga clic en la pestaña "Importar".
    - Haga clic en "Elegir archivo" y seleccione el archivo `RadarEventosDB.SQL` desde su computadora.
    - Asegúrese de que el formato sea "SQL".
    - Haga clic en "Continuar".

4. **Verifique la importación**  
    - Revise que las tablas y datos se hayan importado correctamente.
    - Si ocurre algún error, verifique que el archivo SQL no esté corrupto y que la base de datos esté vacía.

## Notas

- El archivo `RadarEventosDB.SQL` debe encontrarse en su computadora antes de iniciar el proceso.
- Si utiliza la línea de comandos, puede importar con:
  ```
  mysql -u usuario -p nombre_base_de_datos < RadarEventosDB.SQL
  ```
  Reemplace `usuario` y `nombre_base_de_datos` según corresponda.

## IMPORTANTE!!!

    - Esta base de datos contiene un administrador inicial con las siguientes credenciales:
    - email: "admin@admin.com"
    - password: "admin1234"

    - Este administrador inicial debe ser utilizado par la primera configuracion de la base de datos 
    y creacion de los administradores del sistema, hay que cambiar contraseñas nombres y email por unas credenciales mas seguras.
    

---