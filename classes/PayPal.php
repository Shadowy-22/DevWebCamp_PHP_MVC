<?php

namespace Classes;

// Consulta a PayPal si una orden se pagó de verdad
class PayPal {

    // Precio en dólares de cada paquete pago
    private const PRECIOS = [
        1 => '199.00', // Presencial
        2 => '49.00'   // Virtual
    ];

    // Devuelve el paquete y el pago de una orden cobrada, o null si no corresponde
    public static function verificarOrden(string $orden_id) : ?array {
        if(!preg_match('/^[A-Z0-9]{5,40}$/', $orden_id)) {
            return null;
        }

        $orden = self::pedir('/v2/checkout/orders/' . $orden_id, [
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . self::obtenerToken()]
        ]);

        $cobro = $orden['purchase_units'][0]['payments']['captures'][0] ?? null;

        if(!$cobro || $cobro['status'] !== 'COMPLETED' || $cobro['amount']['currency_code'] !== 'USD') {
            return null;
        }

        // El monto cobrado define el paquete
        $paquete_id = array_search($cobro['amount']['value'], self::PRECIOS, true);

        return $paquete_id ? ['paquete_id' => $paquete_id, 'pago_id' => $cobro['id']] : null;
    }

    private static function obtenerToken() : string {
        $respuesta = self::pedir('/v1/oauth2/token', [
            CURLOPT_USERPWD => $_ENV['PAYPAL_CLIENT_ID'] . ':' . $_ENV['PAYPAL_SECRET'],
            CURLOPT_POSTFIELDS => 'grant_type=client_credentials'
        ]);

        return $respuesta['access_token'] ?? '';
    }

    private static function pedir(string $ruta, array $opciones) : array {
        $curl = curl_init($_ENV['PAYPAL_URL'] . $ruta);
        curl_setopt_array($curl, $opciones + [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10
        ]);

        return json_decode((string) curl_exec($curl), true) ?? [];
    }
}
