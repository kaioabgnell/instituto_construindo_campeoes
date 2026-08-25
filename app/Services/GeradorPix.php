<?php

namespace App\Services;

use App\Models\Configuracao;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Support\Facades\Cache;

class GeradorPix
{
    /**
     * Monta o payload BR Code (EMV-QR) estático do PIX, sem valor fixo.
     */
    public function payload(): string
    {
        return Cache::rememberForever('pix.payload', function () {
            $chave = Configuracao::valor('pix_chave', '');
            $beneficiario = $this->normalizar(Configuracao::valor('pix_beneficiario', 'Instituto Construindo Campeoes'), 25);
            $cidade = $this->normalizar(Configuracao::valor('pix_cidade', 'GOIANIA'), 15);

            $merchantAccount = $this->tlv('00', 'br.gov.bcb.pix').$this->tlv('01', $chave);

            $campos = [
                $this->tlv('00', '01'),
                $this->tlv('26', $merchantAccount),
                $this->tlv('52', '0000'),
                $this->tlv('53', '986'),
                $this->tlv('58', 'BR'),
                $this->tlv('59', $beneficiario),
                $this->tlv('60', $cidade),
                $this->tlv('62', $this->tlv('05', '***')),
            ];

            $payloadSemCrc = implode('', $campos).'6304';

            return $payloadSemCrc.$this->crc16($payloadSemCrc);
        });
    }

    public function qrCodeSvg(): string
    {
        return Cache::rememberForever('pix.qrcode.svg', function () {
            $result = Builder::create()
                ->writer(new SvgWriter)
                ->data($this->payload())
                ->errorCorrectionLevel(ErrorCorrectionLevel::High)
                ->size(220)
                ->margin(8)
                ->build();

            return $result->getString();
        });
    }

    public static function limparCache(): void
    {
        Cache::forget('pix.payload');
        Cache::forget('pix.qrcode.svg');
    }

    protected function tlv(string $id, string $valor): string
    {
        return $id.str_pad((string) strlen($valor), 2, '0', STR_PAD_LEFT).$valor;
    }

    protected function normalizar(string $texto, int $limite): string
    {
        $texto = iconv('UTF-8', 'ASCII//TRANSLIT', $texto) ?: $texto;
        $texto = strtoupper(preg_replace('/[^A-Za-z0-9 ]/', '', $texto));

        return substr(trim($texto), 0, $limite);
    }

    protected function crc16(string $payload): string
    {
        $polinomio = 0x1021;
        $resultado = 0xFFFF;

        for ($i = 0; $i < strlen($payload); $i++) {
            $resultado ^= (ord($payload[$i]) << 8);

            for ($j = 0; $j < 8; $j++) {
                $resultado = ($resultado & 0x8000)
                    ? (($resultado << 1) ^ $polinomio)
                    : ($resultado << 1);
                $resultado &= 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($resultado), 4, '0', STR_PAD_LEFT));
    }
}
