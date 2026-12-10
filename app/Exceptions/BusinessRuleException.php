<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Pelanggaran business rule yang harus ditampilkan ke pengguna sebagai pesan,
 * bukan error 500 (mis. menghapus Posyandu yang masih memiliki data).
 */
class BusinessRuleException extends RuntimeException {}
