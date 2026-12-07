<?php
namespace App\Services;

use App\Models\DocumentoVersion;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\IOFactory;
use Smalot\PdfParser\Parser;

class TextExtractorService
{
    /** @return array{0:string,1:string} [texto, metodo] */
    public function extraer(DocumentoVersion $v): array
    {
        if (!Storage::exists($v->ruta_archivo)) {
            throw new \RuntimeException('El archivo no existe en el almacenamiento (¿es un documento de ejemplo del seeder?). Sube uno real.');
        }
        $ruta = Storage::path($v->ruta_archivo);

        $texto = match (strtolower($v->extension)) {
            'pdf' => (new Parser())->parseFile($ruta)->getText(),
            'docx' => $this->docx($ruta),
            'txt' => file_get_contents($ruta),
            default => throw new \RuntimeException('Las imágenes requieren OCR, que aún no está configurado.'),
        };

        $texto = trim(preg_replace('/[ \t]+/', ' ', preg_replace('/\R{3,}/', "\n\n", $texto)));
        if (mb_strlen($texto) < 30) {
            throw new \RuntimeException('No se pudo extraer texto. Puede ser un PDF escaneado (requiere OCR).');
        }
        return [$texto, 'texto'];
    }

    private function docx(string $ruta): string
    {
        $out = '';
        foreach (IOFactory::load($ruta)->getSections() as $s) {
            foreach ($s->getElements() as $e) $out .= $this->elemento($e) . "\n";
        }
        return $out;
    }

    private function elemento($e): string
    {
        if ($e instanceof Table) {
            $filas = [];
            foreach ($e->getRows() as $row) {
                $celdas = [];
                foreach ($row->getCells() as $c) $celdas[] = implode(' ', array_map([$this, 'elemento'], $c->getElements()));
                $filas[] = implode(' | ', $celdas);
            }
            return implode("\n", $filas);
        }
        if (method_exists($e, 'getText') && is_string($e->getText())) return $e->getText();
        if (method_exists($e, 'getElements')) return implode('', array_map([$this, 'elemento'], $e->getElements()));
        return '';
    }
}
