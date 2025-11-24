# Configuración de Laragon para Inventario

## Problema
Si estás viendo un error sobre `server.php` no encontrado, Laragon está intentando ejecutar un archivo PHP directamente.

## Solución

### Opción 1: Usar el servidor de desarrollo de Laravel (Recomendado)
```bash
php artisan serve
```
Luego accede a: `http://127.0.0.1:8000`

### Opción 2: Configurar Laragon correctamente

1. Abre Laragon
2. Ve a **Menu** → **Sitios** → **Administrar**
3. Busca el sitio `inventario` o créalo si no existe
4. Configura el **DocumentRoot** para que apunte a:
   ```
   C:\laragon\www\inventario\public
   ```
5. Asegúrate de que el dominio virtual esté configurado (ej: `inventario.test`)
6. Reinicia Apache/Nginx en Laragon

### Opción 3: Acceder directamente
Si Laragon está configurado con un dominio virtual, accede a:
```
http://inventario.test
```

O si usas localhost:
```
http://localhost/inventario/public
```

## Verificar que todo funciona
```bash
php artisan about
php artisan route:list
```

