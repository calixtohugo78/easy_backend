<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AccessSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        DB::table('perfil_permissao')->truncate();
        DB::table('users')->truncate();
        DB::table('perfis')->truncate();
        DB::table('permissoes')->truncate();

        Schema::enableForeignKeyConstraints();

        DB::table('perfis')->insert([
            [
                'id' => 1,
                'nome' => 'Administrador',
                'descricao' => 'Acesso completo ao sistema',
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'nome' => 'Gestor',
                'descricao' => 'Gestão de operações e relatórios',
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'nome' => 'Operador',
                'descricao' => 'Operação diária com acesso limitado',
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('permissoes')->insert([
            [
                'id' => 1,
                'chave' => 'usuarios.ver',
                'nome' => 'Listar usuários',
                'descricao' => 'Permite visualizar a lista de usuários',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'chave' => 'usuarios.criar',
                'nome' => 'Criar usuários',
                'descricao' => 'Permite criar novos usuários',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'chave' => 'usuarios.editar',
                'nome' => 'Editar usuários',
                'descricao' => 'Permite editar usuários existentes',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'chave' => 'usuarios.excluir',
                'nome' => 'Excluir usuários',
                'descricao' => 'Permite remover usuários',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('perfil_permissao')->insert([
            ['perfil_id' => 1, 'permissao_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['perfil_id' => 1, 'permissao_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['perfil_id' => 1, 'permissao_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['perfil_id' => 1, 'permissao_id' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['perfil_id' => 2, 'permissao_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['perfil_id' => 2, 'permissao_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['perfil_id' => 2, 'permissao_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['perfil_id' => 3, 'permissao_id' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('users')->insert([
            [
                'nome' => 'Administrador',
                'email' => 'admin@itone.local',
                'senha' => Hash::make('admin123'),
                'perfil_id' => 1,
                'ativo' => true,
                'cargo' => 'Administrador do sistema',
                'telefone' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Gestor',
                'email' => 'gestor@itone.local',
                'senha' => Hash::make('gestor123'),
                'perfil_id' => 2,
                'ativo' => true,
                'cargo' => 'Gestor operacional',
                'telefone' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Operador',
                'email' => 'operador@itone.local',
                'senha' => Hash::make('operador123'),
                'perfil_id' => 3,
                'ativo' => true,
                'cargo' => 'Operador',
                'telefone' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

