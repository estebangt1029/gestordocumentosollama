<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('estados', function (Blueprint $t) {
            $t->id(); $t->string('ambito', 30); $t->string('nombre_estado', 50);
            $t->string('descripcion')->nullable(); $t->unique(['ambito', 'nombre_estado']);
        });
        Schema::create('roles', function (Blueprint $t) {
            $t->id(); $t->string('nombre_rol', 50)->unique(); $t->string('descripcion')->nullable();
        });
        Schema::create('permisos', function (Blueprint $t) {
            $t->id(); $t->string('nombre_permiso', 100)->unique(); $t->string('descripcion')->nullable();
        });
        Schema::create('permisos_roles', function (Blueprint $t) {
            $t->foreignId('permiso_id')->constrained('permisos')->cascadeOnDelete();
            $t->foreignId('rol_id')->constrained('roles')->cascadeOnDelete();
            $t->primary(['permiso_id', 'rol_id']);
        });
        Schema::create('personas', function (Blueprint $t) {
            $t->id(); $t->string('per_nombre', 120); $t->string('per_apellidos', 120);
            $t->string('per_correo', 190)->nullable()->unique(); $t->string('per_telefono', 20)->nullable();
            $t->enum('per_tipo_documento', ['CC', 'CE', 'TI', 'PAS', 'NIT'])->default('CC');
            $t->string('per_numero_documento', 20); $t->timestamps();
            $t->unique(['per_tipo_documento', 'per_numero_documento']);
        });
        Schema::create('usuarios', function (Blueprint $t) {
            $t->id(); $t->string('username', 100)->unique();
            $t->foreignId('persona_id')->unique()->constrained('personas')->cascadeOnDelete();
            $t->foreignId('rol_id')->constrained('roles');
            $t->string('password'); $t->foreignId('estado_id')->constrained('estados');
            $t->rememberToken(); $t->timestamps();
        });
        Schema::create('auditoria_usuarios', function (Blueprint $t) {
            $t->id(); $t->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $t->string('accion', 100); $t->string('entidad', 50)->nullable(); $t->unsignedBigInteger('entidad_id')->nullable();
            $t->json('detalle')->nullable(); $t->string('ip', 45)->nullable(); $t->timestamp('created_at')->useCurrent();
        });
        Schema::create('documentos', function (Blueprint $t) {
            $t->id(); $t->foreignId('usuario_id')->constrained('usuarios'); $t->foreignId('estado_id')->constrained('estados');
            $t->string('nombre'); $t->string('observaciones', 500)->nullable();
            $t->unsignedInteger('version_actual')->default(1); $t->timestamps(); $t->softDeletes();
        });
        Schema::create('documento_versiones', function (Blueprint $t) {
            $t->id(); $t->foreignId('documento_id')->constrained('documentos')->cascadeOnDelete();
            $t->unsignedInteger('numero'); $t->string('extension', 10); $t->string('mime_type', 100);
            $t->unsignedBigInteger('peso'); $t->string('ruta_archivo', 500); $t->char('hash_sha256', 64)->index();
            $t->longText('texto_extraido')->nullable(); $t->enum('metodo_extraccion', ['texto', 'ocr', 'vision'])->nullable();
            $t->foreignId('subido_por')->constrained('usuarios'); $t->timestamp('created_at')->useCurrent();
            $t->unique(['documento_id', 'numero']);
        });
        Schema::create('documento_autores', function (Blueprint $t) {
            $t->foreignId('documento_id')->constrained('documentos')->cascadeOnDelete();
            $t->foreignId('persona_id')->constrained('personas');
            $t->primary(['documento_id', 'persona_id']);
        });
        Schema::create('tipos_analisis', function (Blueprint $t) {
            $t->id(); $t->string('codigo', 40)->unique(); $t->string('nombre', 100);
            $t->string('descripcion')->nullable(); $t->text('prompt_base')->nullable();
        });
        Schema::create('analisis', function (Blueprint $t) {
            $t->id(); $t->foreignId('documento_version_id')->constrained('documento_versiones')->cascadeOnDelete();
            $t->foreignId('tipo_analisis_id')->constrained('tipos_analisis');
            $t->unsignedInteger('version_analisis')->default(1); $t->foreignId('estado_id')->constrained('estados');
            $t->string('modelo', 80); $t->json('resultado')->nullable(); $t->longText('resultado_texto')->nullable();
            $t->text('error')->nullable(); $t->unsignedInteger('tokens_entrada')->nullable();
            $t->unsignedInteger('tokens_salida')->nullable(); $t->unsignedInteger('duracion_ms')->nullable();
            $t->foreignId('solicitado_por')->constrained('usuarios'); $t->timestamp('created_at')->useCurrent();
            $t->unique(['documento_version_id', 'tipo_analisis_id', 'version_analisis'], 'uq_analisis_ver');
        });
    }

    public function down(): void
    {
        foreach (['analisis', 'tipos_analisis', 'documento_autores', 'documento_versiones', 'documentos',
                  'auditoria_usuarios', 'usuarios', 'personas', 'permisos_roles', 'permisos', 'roles', 'estados'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
