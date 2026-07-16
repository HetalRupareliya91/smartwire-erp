<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MoveConfigDetailsToOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('conf_switches_6a')->nullable();
            $table->string('conf_switches_16a')->nullable();
            $table->string('conf_switch_2way')->nullable();
            $table->string('conf_switches_heavy')->nullable();
            $table->string('conf_switches_curtain')->nullable();
            $table->string('conf_switch_dimmer_2')->nullable();
            $table->string('conf_socket_6a')->nullable();
            $table->string('conf_socket_16a')->nullable();
            $table->string('conf_fan_reg')->nullable();
            $table->string('conf_door_bell')->nullable();
            $table->string('conf_scene_ctrl')->nullable();
            $table->string('conf_panel_color')->nullable();
            $table->string('conf_frame_color')->nullable();
            $table->string('conf_icon_color')->nullable();
            $table->string('conf_door_lock')->nullable();
            $table->string('conf_room')->nullable();
            $table->string('conf_location_in_room')->nullable();
            $table->string('conf_custom_icon')->nullable();
            $table->string('conf_technology')->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'conf_switches_6a')) {
                $table->dropColumn([
                    'conf_switches_6a',
                    'conf_switches_16a',
                    'conf_switch_2way',
                    'conf_switches_heavy',
                    'conf_switches_curtain',
                    'conf_switch_dimmer_2',
                    'conf_socket_6a',
                    'conf_socket_16a',
                    'conf_fan_reg',
                    'conf_door_bell',
                    'conf_scene_ctrl',
                    'conf_panel_color',
                    'conf_frame_color',
                    'conf_door_lock',
                    'conf_room',
                    'conf_location_in_room',
                    'conf_custom_icon',
                    'conf_technology'
                ]);
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('conf_switches_6a')->nullable();
            $table->string('conf_switches_16a')->nullable();
            $table->string('conf_switch_2way')->nullable();
            $table->string('conf_switches_heavy')->nullable();
            $table->string('conf_switches_curtain')->nullable();
            $table->string('conf_switch_dimmer_2')->nullable();
            $table->string('conf_socket_6a')->nullable();
            $table->string('conf_socket_16a')->nullable();
            $table->string('conf_fan_reg')->nullable();
            $table->string('conf_door_bell')->nullable();
            $table->string('conf_scene_ctrl')->nullable();
            $table->string('conf_panel_color')->nullable();
            $table->string('conf_frame_color')->nullable();
            $table->string('conf_door_lock')->nullable();
            $table->string('conf_room')->nullable();
            $table->string('conf_location_in_room')->nullable();
            $table->string('conf_custom_icon')->nullable();
            $table->string('conf_technology')->nullable();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn([
                'conf_switches_6a',
                'conf_switches_16a',
                'conf_switch_2way',
                'conf_switches_heavy',
                'conf_switches_curtain',
                'conf_switch_dimmer_2',
                'conf_socket_6a',
                'conf_socket_16a',
                'conf_fan_reg',
                'conf_door_bell',
                'conf_scene_ctrl',
                'conf_panel_color',
                'conf_frame_color',
                'conf_icon_color',
                'conf_door_lock',
                'conf_room',
                'conf_location_in_room',
                'conf_custom_icon',
                'conf_technology'
            ]);
        });
    }
}
