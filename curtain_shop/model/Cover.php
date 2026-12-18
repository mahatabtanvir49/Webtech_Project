<?php
// Existing XAMPP databases need no migration. Each cover is keyed to its table and ID.
// Only the image endpoint reads these non-executable files from the private uploads folder.
final class Cover
{
    private const MIME = ['image/jpeg','image/png','image/webp'];
    private const DIR = __DIR__.'/../uploads/catalog';

    public static function supports(string $section): bool
    {
        return in_array($section,['products','categories'],true);
    }

    private static function path(string $section,int $id): string
    {
        if (!self::supports($section) || $id < 1) {
            throw new DomainException('Invalid photo reference.');
        }
        return self::DIR.'/'.$section.'-'.$id.'.img';
    }

    public static function uploaded(string $section, int $id): ?string
    {
        if (!is_file(self::path($section,$id))) {
            return null;
        }
        return '?page=cover&section='.$section.'&id='.$id;
    }

    public static function category(int $id,string $name): string
    {
        $fallback = match (strtolower(trim($name))) {
            'blackout'=>'blackout', 'sheer'=>'sheer', 'thermal'=>'thermal',
            'decorative'=>'decorative', default=>'studio'
        };
        return self::uploaded('categories',$id) ?? "assets/store/$fallback.webp";
    }

    public static function product(array $product): string
    {
        $photo = self::uploaded('products',$product['id']);
        if ($photo) {
            return $photo;
        }
        $sample = match (strtolower($product['name'].'|'.$product['color'])) {
            'pearl muslin|sand'=>'sand', 'midnight twill|navy'=>'navy',
            'meadow jacquard|sage'=>'meadow', 'dusk velvet|forest green'=>'blackout',
            'sundown linen|rust'=>'thermal', 'cloud voile|ivory'=>'sheer',
            default=>null
        };
        return $sample ? "assets/store/$sample.webp" : self::category($product['category_id'],$product['category']);
    }

    public static function send(string $section, int $id): void
    {
        $file = self::path($section,$id);
        $type = is_file($file) ? mime_content_type($file) : '';
        if (!in_array($type,self::MIME,true)) {
            http_response_code(404);
            exit;
        }
        header('Content-Type: '.$type);
        header('Cache-Control: private, no-cache');
        session_write_close();
        readfile($file);
        exit;
    }

    // Validate before the database transaction. Never use the incoming filename.
    public static function checkUpload(?array $photo): ?string
    {
        if (!$photo || $photo['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($photo['error'] !== UPLOAD_ERR_OK || $photo['size'] > 2*1024*1024
            || !is_uploaded_file($photo['tmp_name'])) {
            throw new DomainException('Please choose a photo up to 2 MB.');
        }
        $file = $photo['tmp_name'];
        $info = @getimagesize($file);
        if (!$info || !in_array($info['mime'],self::MIME,true) || $info['mime'] !== mime_content_type($file)
            || $info[0] > 6000 || $info[1] > 6000) {
            throw new DomainException('Choose a valid JPG, PNG or WebP image up to 6000 × 6000 pixels.');
        }
        return $file;
    }

    public static function replace(string $section, int $id, string $file): void
    {
        $path = self::path($section,$id);
        if (!is_dir(self::DIR) && !@mkdir(self::DIR,0755,true) && !is_dir(self::DIR)) {
            throw new DomainException('Check write access to uploads/catalog.');
        }
        if (!@move_uploaded_file($file,$path)) {
            throw new DomainException('The photo could not be saved. Check uploads/catalog permissions.');
        }
    }

    public static function remove(string $section, int $id): void
    {
        $path = self::path($section,$id);
        if (is_file($path) && !@unlink($path)) {
            throw new DomainException('The photo could not be removed. Check uploads/catalog permissions.');
        }
    }
}
