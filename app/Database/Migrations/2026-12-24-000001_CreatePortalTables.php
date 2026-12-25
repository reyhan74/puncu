<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePortalTables extends Migration
{
    public function up()
    {
        $timestamps = [
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ];

        // users
        $this->forge->addField(array_merge([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'          => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'admin'],
            'last_login_at' => ['type' => 'DATETIME', 'null' => true],
        ], $timestamps));
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users', true);

        // settings
        $this->forge->addField(array_merge([
            'id'    => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'key'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'value' => ['type' => 'TEXT', 'null' => true],
        ], $timestamps));
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('key');
        $this->forge->createTable('settings', true);

        // categories
        $this->forge->addField(array_merge([
            'id'    => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'slug'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'warna' => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'success'],
        ], $timestamps));
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('categories', true);

        // perangkat
        $this->forge->addField(array_merge([
            'id'      => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'jabatan' => ['type' => 'VARCHAR', 'constraint' => 120],
            'tugas'   => ['type' => 'TEXT'],
            'urutan'  => ['type' => 'INT', 'default' => 0],
            'aktif'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ], $timestamps));
        $this->forge->addKey('id', true);
        $this->forge->createTable('perangkat', true);

        // lembaga
        $this->forge->addField(array_merge([
            'id'        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'      => ['type' => 'VARCHAR', 'constraint' => 120],
            'deskripsi' => ['type' => 'TEXT'],
            'icon'      => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'bi-people-fill'],
            'urutan'    => ['type' => 'INT', 'default' => 0],
            'aktif'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ], $timestamps));
        $this->forge->addKey('id', true);
        $this->forge->createTable('lembaga', true);

        // posts
        $this->forge->addField(array_merge([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'category_id'  => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 180],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'excerpt'      => ['type' => 'TEXT', 'null' => true],
            'content'      => ['type' => 'LONGTEXT'],
            'image'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'published'],
            'published_at' => ['type' => 'DATETIME', 'null' => true],
            'views'        => ['type' => 'INT', 'default' => 0],
        ], $timestamps));
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('posts', true);

        // wisata_pos
        $this->forge->addField(array_merge([
            'id'        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'deskripsi' => ['type' => 'TEXT'],
            'estimasi'  => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'tipe'      => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pos'],
            'urutan'    => ['type' => 'INT', 'default' => 0],
            'aktif'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ], $timestamps));
        $this->forge->addKey('id', true);
        $this->forge->createTable('wisata_pos', true);

        // checklist_items
        $this->forge->addField(array_merge([
            'id'     => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'label'  => ['type' => 'VARCHAR', 'constraint' => 180],
            'urutan' => ['type' => 'INT', 'default' => 0],
            'aktif'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ], $timestamps));
        $this->forge->addKey('id', true);
        $this->forge->createTable('checklist_items', true);

        // kopi_variants
        $this->forge->addField(array_merge([
            'id'        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'olahan'    => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'deskripsi' => ['type' => 'TEXT'],
            'image'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'urutan'    => ['type' => 'INT', 'default' => 0],
            'aktif'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ], $timestamps));
        $this->forge->addKey('id', true);
        $this->forge->createTable('kopi_variants', true);

        // umkm
        $this->forge->addField(array_merge([
            'id'        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'kategori'  => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'deskripsi' => ['type' => 'TEXT'],
            'image'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'kontak'    => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'alamat'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'urutan'    => ['type' => 'INT', 'default' => 0],
            'aktif'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ], $timestamps));
        $this->forge->addKey('id', true);
        $this->forge->createTable('umkm', true);

        // fasilitas
        $this->forge->addField(array_merge([
            'id'        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'deskripsi' => ['type' => 'TEXT'],
            'icon'      => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'bi-building'],
            'urutan'    => ['type' => 'INT', 'default' => 0],
            'aktif'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ], $timestamps));
        $this->forge->addKey('id', true);
        $this->forge->createTable('fasilitas', true);

        // faqs
        $this->forge->addField(array_merge([
            'id'        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'pertanyaan' => ['type' => 'TEXT'],
            'jawaban'   => ['type' => 'TEXT'],
            'urutan'    => ['type' => 'INT', 'default' => 0],
            'aktif'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ], $timestamps));
        $this->forge->addKey('id', true);
        $this->forge->createTable('faqs', true);

        // gallery_items
        $this->forge->addField(array_merge([
            'id'      => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'judul'   => ['type' => 'VARCHAR', 'constraint' => 180],
            'image'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'caption' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'kategori' => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Umum'],
            'urutan'  => ['type' => 'INT', 'default' => 0],
            'aktif'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ], $timestamps));
        $this->forge->addKey('id', true);
        $this->forge->createTable('gallery_items', true);

        // contact_messages
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'telepon'    => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'topik'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'pesan'      => ['type' => 'TEXT'],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'is_read'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('is_read');
        $this->forge->createTable('contact_messages', true);
    }

    public function down()
    {
        $this->forge->dropTable('contact_messages', true);
        $this->forge->dropTable('gallery_items', true);
        $this->forge->dropTable('faqs', true);
        $this->forge->dropTable('fasilitas', true);
        $this->forge->dropTable('umkm', true);
        $this->forge->dropTable('kopi_variants', true);
        $this->forge->dropTable('checklist_items', true);
        $this->forge->dropTable('wisata_pos', true);
        $this->forge->dropTable('posts', true);
        $this->forge->dropTable('lembaga', true);
        $this->forge->dropTable('perangkat', true);
        $this->forge->dropTable('categories', true);
        $this->forge->dropTable('settings', true);
        $this->forge->dropTable('users', true);
    }
}
