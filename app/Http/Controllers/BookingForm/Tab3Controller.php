<?php

namespace App\Http\Controllers\BookingForm;

use App\Dto\BookingForm\Tab3Dto;
use App\Models\Booking;
use App\Models\FurnitureOthers;
use App\Repositories\Tab3Repository;
use App\Http\Requests\Tab3Request;
use App\Http\Controllers\Controller;
use App\Models\AppliancesAC;
use App\Models\AppliancesComputer;
use App\Models\AppliancesFridge;
use App\Models\AppliancesHomeUtility;
use App\Models\AppliancesTV;
use App\Models\BathroomUtility;
use App\Models\Cartoon;
use App\Models\FurnitureAlmirah;
use App\Models\FurnitureBed;
use App\Models\FurnitureChair;
use App\Models\FurnitureMateress;
use App\Models\FurnitureSofa;
use App\Models\FurnitureTable;
use App\Models\GunnyBag;
use App\Models\GymEquipment;
use App\Models\Invertor;
use App\Models\KitchenUtility;
use App\Models\MusicIntrument;
use App\Models\Plant;
use App\Models\Suitcase;
use App\Models\Trunk;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class Tab3Controller extends Controller
{
    private $_repo = null;
    private $_directory = 'auth.pages.bookings';
    private $_route = 'tab3s';

    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(Tab3Repository $repo)
    {
        $this->_repo = $repo;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['all'] = $this->_repo->index();
        return view($this->_directory . '.all', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view($this->_directory . '.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Tab3Request $request)
    // {
    //     try {
    //         $this->_repo->store(Tab3Dto::fromRequest($request->validated()));
    //         return redirect()->route('create_booking', ['tab' => "4", 'company_id' => $request->company_id, 'booking_id' => $request->booking_id])->with('success', 'Booking successfully created.');
    //     } catch (\Throwable $th) {
    //         return redirect()->back()->with('error', 'Something went wrong. Please try again.');
    //     }
    // }

    public function store(Request $request)
    {
        // dd($request ->all());
        try {
            $booking = Booking::where('id', $request->booking_id)->first();
            $furnitire_sofa = FurnitureSofa::where('booking_id',  $request->booking_id)->first();
            if($furnitire_sofa)
            {
                $furnitire_sofa->booking_id = $request->booking_id;
                $furnitire_sofa->single_seater_sofa = $request->singleseatersofa;
                $furnitire_sofa->twoseatersofa = $request->twoseatersofa;
                $furnitire_sofa->threeseatersofa = $request->threeseatersofa;
                $furnitire_sofa->fourseatersofa = $request->fourseatersofa;
                $furnitire_sofa->fiveseatersofa = $request->fiveseatersofa;
                $furnitire_sofa->sixseatersofa = $request->sixseatersofa;
                $furnitire_sofa->reclinersofa = $request->reclinesofa;
                $furnitire_sofa->sofa_cum_bed = $request->sofacumbed;
                $furnitire_sofa->l_shape_sofa = $request->lshapesofa;
                $furnitire_sofa->puffy = $request->puffy;
                $furnitire_sofa->settee = $request->settee;
                $furnitire_sofa->save();
            }
            else
            {
                $furnitire_sofa = new FurnitureSofa();
                $furnitire_sofa->booking_id = $request->booking_id;
                $furnitire_sofa->single_seater_sofa = $request->singleseatersofa;
                $furnitire_sofa->twoseatersofa = $request->twoseatersofa;
                $furnitire_sofa->threeseatersofa = $request->threeseatersofa;
                $furnitire_sofa->fourseatersofa = $request->fourseatersofa;
                $furnitire_sofa->fiveseatersofa = $request->fiveseatersofa;
                $furnitire_sofa->sixseatersofa = $request->sixseatersofa;
                $furnitire_sofa->reclinersofa = $request->reclinesofa;
                $furnitire_sofa->sofa_cum_bed = $request->sofacumbed;
                $furnitire_sofa->l_shape_sofa = $request->lshapesofa;
                $furnitire_sofa->puffy = $request->puffy;
                $furnitire_sofa->settee = $request->settee;
                $furnitire_sofa->save();

            }


            $furnitire_bed = FurnitureBed::where('booking_id', $request->booking_id)->first();
            if($furnitire_bed)
            {
                $furnitire_bed->double_bed_dismantallable = $request->doublebed_d;
                $furnitire_bed->double_bed_non_dismantallable = $request->doublebed_n;
                $furnitire_bed->single_bed_dismantallable = $request->singlebed_d;
                $furnitire_bed->single_bed_non_dismantallable = $request->singlebed_n;
                $furnitire_bed->bunk_bed = $request->bunkbed;
                $furnitire_bed->folding_cot = $request->foldingcot;
                $furnitire_bed->diwan = $request->diwan;
                $furnitire_bed->hospital_bed = $request->hospitalbed;
                $furnitire_bed->diwan_cum_bed = $request->deewancumbed;
                $furnitire_bed->baby_bed = $request->babybed;
                $furnitire_bed->cradle = $request->cradle;
                $furnitire_bed->save();
            }
            else
            {
                $furnitire_bed = new FurnitureBed();
                $furnitire_bed->booking_id = $request->booking_id;
                $furnitire_bed->double_bed_dismantallable = $request->doublebed_d;
                $furnitire_bed->double_bed_non_dismantallable = $request->doublebed_n;
                $furnitire_bed->single_bed_dismantallable = $request->singlebed_d;
                $furnitire_bed->single_bed_non_dismantallable = $request->singlebed_n;
                $furnitire_bed->bunk_bed = $request->bunkbed;
                $furnitire_bed->folding_cot = $request->foldingcot;
                $furnitire_bed->diwan = $request->diwan;
                $furnitire_bed->hospital_bed = $request->hospitalbed;
                $furnitire_bed->diwan_cum_bed = $request->deewancumbed;
                $furnitire_bed->baby_bed = $request->babybed;
                $furnitire_bed->cradle = $request->cradle;
                $furnitire_bed->save();
            }


            $furnitire_materess = FurnitureMateress::where('booking_id', $request->booking_id)->first();
            if($furnitire_materess)
            {
                $furnitire_materess->single_mattress_foldable = $request->singlemateress_f;
                $furnitire_materess->single_mattress_non_foldable = $request->singlemateress_n;
                $furnitire_materess->double_mattress_foldable = $request->doubleemateress_f;
                $furnitire_materess->double_mattress_non_foldable = $request->doubleemateress_n;
                $furnitire_materess->save();
            }
            else
            {
                $furnitire_materess = new FurnitureMateress();
                $furnitire_materess->booking_id = $request->booking_id;
                $furnitire_materess->single_mattress_foldable = $request->singlemateress_f;
                $furnitire_materess->single_mattress_non_foldable = $request->singlemateress_n;
                $furnitire_materess->double_mattress_foldable = $request->doubleemateress_f;
                $furnitire_materess->double_mattress_non_foldable = $request->doubleemateress_n;
                $furnitire_materess->save();
            }


            $furnitire_almirah = FurnitureAlmirah::where('booking_id', $request->booking_id)->first();
            if( $furnitire_almirah)
            {
                $furnitire_almirah->half_size_almirah = $request->halfsize_almirah;
                $furnitire_almirah->double_door_metal_almirah = $request->doubledoor_almirah_metal;
                $furnitire_almirah->double_door_wooden_almirah = $request->doubledoor_almirah_wooden;
                $furnitire_almirah->double_door_plastic_almirah = $request->doubledoor_almirah_plastic;
                $furnitire_almirah->sliding_door_almirah = $request->slidingdoor_almirah;
                $furnitire_almirah->triple_door_metal_almirah = $request->tripledoor_almirah_metal;
                $furnitire_almirah->triple_door_wooden_almirah = $request->tripledoor_almirah_wooden;
                $furnitire_almirah->four_door_metal_almirah = $request->fourdoor_almirah_metal;
                $furnitire_almirah->four_door_wooden_almirah = $request->fourdoor_almirah_wooden;
                $furnitire_almirah->five_door_metal_almirah = $request->fivedoor_almirah_metal;
                $furnitire_almirah->five_door_wooden_almirah = $request->fivedoor_almirah_wooden;
                $furnitire_almirah->small_chest_of_drawer = $request->drawerchest_small;
                $furnitire_almirah->medium_chest_of_drawer = $request->drawerchest_medium;
                $furnitire_almirah->cloth_wardrobe = $request->cloth_wardrobe;
                $furnitire_almirah->sliding_door_wardrobe = $request->sliding_wardrobe;
                $furnitire_almirah->save();
            }
            else
            {
                $furnitire_almirah = new FurnitureAlmirah();
                $furnitire_almirah->booking_id = $request->booking_id;
                $furnitire_almirah->half_size_almirah = $request->halfsize_almirah;
                $furnitire_almirah->double_door_metal_almirah = $request->doubledoor_almirah_metal;
                $furnitire_almirah->double_door_wooden_almirah = $request->doubledoor_almirah_wooden;
                $furnitire_almirah->double_door_plastic_almirah = $request->doubledoor_almirah_plastic;
                $furnitire_almirah->sliding_door_almirah = $request->slidingdoor_almirah;
                $furnitire_almirah->triple_door_metal_almirah = $request->tripledoor_almirah_metal;
                $furnitire_almirah->triple_door_wooden_almirah = $request->tripledoor_almirah_wooden;
                $furnitire_almirah->four_door_metal_almirah = $request->fourdoor_almirah_metal;
                $furnitire_almirah->four_door_wooden_almirah = $request->fourdoor_almirah_wooden;
                $furnitire_almirah->five_door_metal_almirah = $request->fivedoor_almirah_metal;
                $furnitire_almirah->five_door_wooden_almirah = $request->fivedoor_almirah_wooden;
                $furnitire_almirah->small_chest_of_drawer = $request->drawerchest_small;
                $furnitire_almirah->medium_chest_of_drawer = $request->drawerchest_medium;
                $furnitire_almirah->cloth_wardrobe = $request->cloth_wardrobe;
                $furnitire_almirah->sliding_door_wardrobe = $request->sliding_wardrobe;
                $furnitire_almirah->save();
            }


            $furnitire_chair = FurnitureChair::where('booking_id', $request->booking_id)->first();
            if($furnitire_chair)
            {
                $furnitire_chair->plastic_chair = $request->plastic_chair;
                $furnitire_chair->dinning_table_chair = $request->dinning_chair;
                $furnitire_chair->office_chair = $request->office_chair;
                $furnitire_chair->computer_chair = $request->computer_chair;
                $furnitire_chair->rocking_chair = $request->rocking_chair;
                $furnitire_chair->bean_bag = $request->bean_bag;
                $furnitire_chair->puffy = $request->puffy_chair;
                $furnitire_chair->folding_chair = $request->folding_chair;
                $furnitire_chair->bench = $request->bench;
                $furnitire_chair->wooden_chair = $request->wooden_chair;
                $furnitire_chair->cane_chair = $request->cane_chair;
                $furnitire_chair->save();
            }
            else
            {
                $furnitire_chair = new FurnitureChair();
                $furnitire_chair->booking_id = $request->booking_id;
                $furnitire_chair->plastic_chair = $request->plastic_chair;
                $furnitire_chair->dinning_table_chair = $request->dinning_chair;
                $furnitire_chair->office_chair = $request->office_chair;
                $furnitire_chair->computer_chair = $request->computer_chair;
                $furnitire_chair->rocking_chair = $request->rocking_chair;
                $furnitire_chair->bean_bag = $request->bean_bag;
                $furnitire_chair->puffy = $request->puffy_chair;
                $furnitire_chair->folding_chair = $request->folding_chair;
                $furnitire_chair->bench = $request->bench;
                $furnitire_chair->wooden_chair = $request->wooden_chair;
                $furnitire_chair->cane_chair = $request->cane_chair;
                $furnitire_chair->save();
            }


            $furnitire_table = FurnitureTable::where('booking_id', $request->booking_id)->first();
            if($furnitire_table)
            {
                $furnitire_table->office_table = $request->office_table;
                $furnitire_table->study_table = $request->study_table;
                $furnitire_table->computer_table = $request->computer_table;
                $furnitire_table->center_table = $request->center_table;
                $furnitire_table->teapoy_table = $request->teapoy_table;
                $furnitire_table->dinning_table = $request->dinning_table;
                $furnitire_table->bed_side_table = $request->bedside_table;
                $furnitire_table->side_table = $request->side_table;
                $furnitire_table->corner_table = $request->corner_table;
                $furnitire_table->folding_table_small = $request->folding_table_small;
                $furnitire_table->folding_table_big = $request->folding_table_big;
                $furnitire_table->console_table = $request->console_table;
                $furnitire_table->plastic_table = $request->plastic_table;
                $furnitire_table->save();
            }
            else
            {
                $furnitire_table = new FurnitureTable();
                $furnitire_table->booking_id = $request->booking_id;
                $furnitire_table->office_table = $request->office_table;
                $furnitire_table->study_table = $request->study_table;
                $furnitire_table->computer_table = $request->computer_table;
                $furnitire_table->center_table = $request->center_table;
                $furnitire_table->teapoy_table = $request->teapoy_table;
                $furnitire_table->dinning_table = $request->dinning_table;
                $furnitire_table->bed_side_table = $request->bedside_table;
                $furnitire_table->side_table = $request->side_table;
                $furnitire_table->corner_table = $request->corner_table;
                $furnitire_table->folding_table_small = $request->folding_table_small;
                $furnitire_table->folding_table_big = $request->folding_table_big;
                $furnitire_table->console_table = $request->console_table;
                $furnitire_table->plastic_table = $request->plastic_table;
                $furnitire_table->save();
            }


            $furnitire_others = FurnitureOthers::where('booking_id', $request->booking_id)->first();
            if($furnitire_others)
            {
                $furnitire_others->wall_unit = $request->wall_unit;
                $furnitire_others->tv_unit = $request->tv_unit;
                $furnitire_others->small_bookshelf = $request->bookshelf_small;
                $furnitire_others->big_bookshelf = $request->bookshelf_big;
                $furnitire_others->crockery_unit = $request->crockery_unit;
                $furnitire_others->glass_showcase = $request->crockery_glass_showcase;
                $furnitire_others->showcase = $request->showcase;
                $furnitire_others->marble_mandir_big = $request->marble_mandir_big;
                $furnitire_others->marble_mandir_medium = $request->marble_mandir_medium;
                $furnitire_others->wooden_mandir = $request->wooden_mandir;
                $furnitire_others->dressing_table = $request->dressing_table;
                $furnitire_others->shoe_rack = $request->shoe_rack;
                $furnitire_others->bar_unit = $request->bar_unit;
                $furnitire_others->mirror = $request->mirror;
                $furnitire_others->corner_stand = $request->corner_stand;
                $furnitire_others->bar_trolley = $request->bar_trolley;
                $furnitire_others->file_rack = $request->file_rack;
                $furnitire_others->save();
            }
            else
            {
                $furnitire_others = new FurnitureOthers();
                $furnitire_others->booking_id = $request->booking_id;
                $furnitire_others->wall_unit = $request->wall_unit;
                $furnitire_others->tv_unit = $request->tv_unit;
                $furnitire_others->small_bookshelf = $request->bookshelf_small;
                $furnitire_others->big_bookshelf = $request->bookshelf_big;
                $furnitire_others->crockery_unit = $request->crockery_unit;
                $furnitire_others->glass_showcase = $request->crockery_glass_showcase;
                $furnitire_others->showcase = $request->showcase;
                $furnitire_others->marble_mandir_big = $request->marble_mandir_big;
                $furnitire_others->marble_mandir_medium = $request->marble_mandir_medium;
                $furnitire_others->wooden_mandir = $request->wooden_mandir;
                $furnitire_others->dressing_table = $request->dressing_table;
                $furnitire_others->shoe_rack = $request->shoe_rack;
                $furnitire_others->bar_unit = $request->bar_unit;
                $furnitire_others->mirror = $request->mirror;
                $furnitire_others->corner_stand = $request->corner_stand;
                $furnitire_others->bar_trolley = $request->bar_trolley;
                $furnitire_others->file_rack = $request->file_rack;
                $furnitire_others->save();
            }


            $appliances_tv = AppliancesTV::where('booking_id', $request->booking_id)->first();
            if($appliances_tv)
            {
                $appliances_tv->up_to_28 = $request->upto_28;
                $appliances_tv->from_29_to_43 = $request->from_29_43;
                $appliances_tv->from_49_to_55 = $request->from_49_55;
                $appliances_tv->above_55 = $request->above_55;
                $appliances_tv->home_theater = $request->home_theater;
                $appliances_tv->save();
            }
            else
            {
                $appliances_tv = new AppliancesTV();
                $appliances_tv->booking_id = $request->booking_id;
                $appliances_tv->up_to_28 = $request->upto_28;
                $appliances_tv->from_29_to_43 = $request->from_29_43;
                $appliances_tv->from_49_to_55 = $request->from_49_55;
                $appliances_tv->above_55 = $request->above_55;
                $appliances_tv->home_theater = $request->home_theater;
                $appliances_tv->save();
            }


            $appliances_fridge = AppliancesFridge::where('booking_id', $request->booking_id)->first();
            if($appliances_fridge)
            {
                $appliances_fridge->mini_fridge = $request->mini_fridge;
                $appliances_fridge->upto_80_ltrs = $request->small_80_liter;
                $appliances_fridge->medium_300_ltrs = $request->medium_300_liter;
                $appliances_fridge->upto_400_ltrs = $request->large_400_liter;
                $appliances_fridge->above_450 = $request->large_450_liter;
                $appliances_fridge->save();
            }
            else
            {
                $appliances_fridge = new AppliancesFridge();
                $appliances_fridge->booking_id = $request->booking_id;
                $appliances_fridge->mini_fridge = $request->mini_fridge;
                $appliances_fridge->upto_80_ltrs = $request->small_80_liter;
                $appliances_fridge->medium_300_ltrs = $request->medium_300_liter;
                $appliances_fridge->upto_400_ltrs = $request->large_400_liter;
                $appliances_fridge->above_450 = $request->large_450_liter;
                $appliances_fridge->save();
            }


            $appliances_ac = AppliancesAC::where('booking_id', $request->booking_id)->first();
            if($appliances_ac )
            {
                $appliances_ac->ac_split = $request->ac_split;
                $appliances_ac->ac_window = $request->ac_window;
                $appliances_ac->ac_tower = $request->ac_tower;
                $appliances_ac->cooler = $request->cooler;
                $appliances_ac->ceiling_fan = $request->ceiling_fan;
                $appliances_ac->table_fan = $request->table_fan;
                $appliances_ac->save();
            }
            else
            {
                $appliances_ac = new AppliancesAC();
                $appliances_ac->booking_id = $request->booking_id;
                $appliances_ac->ac_split = $request->ac_split;
                $appliances_ac->ac_window = $request->ac_window;
                $appliances_ac->ac_tower = $request->ac_tower;
                $appliances_ac->cooler = $request->cooler;
                $appliances_ac->ceiling_fan = $request->ceiling_fan;
                $appliances_ac->table_fan = $request->table_fan;
                $appliances_ac->save();
            }


            $appliances_computer = AppliancesComputer::where('booking_id', $request->booking_id)->first();
            if($appliances_computer)
            {
                $appliances_computer->computer = $request->computer;
                $appliances_computer->printer = $request->printer;
                $appliances_computer->scanner = $request->scanner;
                $appliances_computer->save();
            }
            else
            {
                $appliances_computer = new AppliancesComputer();
                $appliances_computer->booking_id = $request->booking_id;
                $appliances_computer->computer = $request->computer;
                $appliances_computer->printer = $request->printer;
                $appliances_computer->scanner = $request->scanner;
                $appliances_computer->save();
            }


            $appliances_home_utility = AppliancesHomeUtility::where('booking_id', $request->booking_id)->first();
            if($appliances_home_utility)
            {
                $appliances_home_utility->swing_machine = $request->swing_machine;
                $appliances_home_utility->vacuum_cleaner = $request->vaccum_cleaner;
                $appliances_home_utility->lamp = $request->lamp;
                $appliances_home_utility->iron_board = $request->iron_board;
                $appliances_home_utility->dish_antenna = $request->dish_antenna;
                $appliances_home_utility->decorative_items = $request->decorative_items;
                $appliances_home_utility->mirror_big = $request->mirror_big;
                $appliances_home_utility->ladder = $request->ladder;
                $appliances_home_utility->save();
            }
            else
            {
                $appliances_home_utility = new AppliancesHomeUtility();
                $appliances_home_utility->booking_id = $request->booking_id;
                $appliances_home_utility->swing_machine = $request->swing_machine;
                $appliances_home_utility->vacuum_cleaner = $request->vaccum_cleaner;
                $appliances_home_utility->lamp = $request->lamp;
                $appliances_home_utility->iron_board = $request->iron_board;
                $appliances_home_utility->dish_antenna = $request->dish_antenna;
                $appliances_home_utility->decorative_items = $request->decorative_items;
                $appliances_home_utility->mirror_big = $request->mirror_big;
                $appliances_home_utility->ladder = $request->ladder;
                $appliances_home_utility->save();
            }


            $bathroom_utility = BathroomUtility::where('booking_id', $request->booking_id)->first();
            if($bathroom_utility)
            {
                $bathroom_utility->washing_machine = $request->washing_machine;
                $bathroom_utility->bucket = $request->bucket;
                $bathroom_utility->tub = $request->tub;
                $bathroom_utility->geyser = $request->geyser;
                $bathroom_utility->bathtub = $request->bathtub;
                $bathroom_utility->water_drum = $request->water_drum;
                $bathroom_utility->save();
            }
            else
            {
                $bathroom_utility = new BathroomUtility();
                $bathroom_utility->booking_id = $request->booking_id;
                $bathroom_utility->washing_machine = $request->washing_machine;
                $bathroom_utility->bucket = $request->bucket;
                $bathroom_utility->tub = $request->tub;
                $bathroom_utility->geyser = $request->geyser;
                $bathroom_utility->bathtub = $request->bathtub;
                $bathroom_utility->water_drum = $request->water_drum;
                $bathroom_utility->save();
            }


            $kitchen_utility = KitchenUtility::where('booking_id', $request->booking_id)->first();
            if($kitchen_utility)
            {
                $kitchen_utility->kitchen_trolley = $request->kitchen_trolly;
                $kitchen_utility->kitchen_wall_unit = $request->kitchen_wall_unit;
                $kitchen_utility->gas_stove = $request->gas_stove;
                $kitchen_utility->kitchen_rack = $request->kitchen_rack;
                $kitchen_utility->cooking_range = $request->cooking_range;
                $kitchen_utility->gas_cylinder = $request->gas_cylinder;
                $kitchen_utility->microwave_otg = $request->microwave;
                $kitchen_utility->water_purifier = $request->water_purifier;
                $kitchen_utility->dishwasher = $request->dish_washer;
                $kitchen_utility->exhaust_fan = $request->exhaust_fan;
                $kitchen_utility->chimney = $request->chimney;
                $kitchen_utility->save();
            }
            else
            {
                $kitchen_utility = new KitchenUtility();
                $kitchen_utility->booking_id = $request->booking_id;
                $kitchen_utility->kitchen_trolley = $request->kitchen_trolly;
                $kitchen_utility->kitchen_wall_unit = $request->kitchen_wall_unit;
                $kitchen_utility->gas_stove = $request->gas_stove;
                $kitchen_utility->kitchen_rack = $request->kitchen_rack;
                $kitchen_utility->cooking_range = $request->cooking_range;
                $kitchen_utility->gas_cylinder = $request->gas_cylinder;
                $kitchen_utility->microwave_otg = $request->microwave;
                $kitchen_utility->water_purifier = $request->water_purifier;
                $kitchen_utility->dishwasher = $request->dish_washer;
                $kitchen_utility->exhaust_fan = $request->exhaust_fan;
                $kitchen_utility->chimney = $request->chimney;
                $kitchen_utility->save();
            }


            $cartoon = Cartoon::where('booking_id', $request->booking_id)->first();
            if($cartoon)
            {
                $cartoon->self_packed_boxes = $request->self_packed_box;
                $cartoon->company_carton_boxes = $request->company_packed_box;
                $cartoon->save();
            }
            else
            {
                $cartoon = new Cartoon();
                $cartoon->booking_id = $request->booking_id;
                $cartoon->self_packed_boxes = $request->self_packed_box;
                $cartoon->company_carton_boxes = $request->company_packed_box;
                $cartoon->save();
            }


            $gunny_bag = GunnyBag::where('booking_id', $request->booking_id)->first();
            if($gunny_bag)
            {
                $gunny_bag->self_packed_bags = $request->self_packed_bag;
                $gunny_bag->company_gunny_bags = $request->company_packed_bag;
                $gunny_bag->self_packed_jumbo_plastic_bags = $request->self_packed_jumboo_bag;
                $gunny_bag->save();
            }
            else
            {
                $gunny_bag = new GunnyBag();
                $gunny_bag->booking_id = $request->booking_id;
                $gunny_bag->self_packed_bags = $request->self_packed_bag;
                $gunny_bag->company_gunny_bags = $request->company_packed_bag;
                $gunny_bag->self_packed_jumbo_plastic_bags = $request->self_packed_jumboo_bag;
                $gunny_bag->save();
            }


            $suit_case = Suitcase::where('booking_id', $request->booking_id)->first();
            if($suit_case)
            {
                $suit_case->small_suitcase_bags = $request->small_suitcase;
                $suit_case->medium_suitcase_bags = $request->medium_suitcase;
                $suit_case->large_suitcase_bags = $request->large_suitcase;
                $suit_case->save();
            }
            else
            {
                $suit_case = new Suitcase();
                $suit_case->booking_id = $request->booking_id;
                $suit_case->small_suitcase_bags = $request->small_suitcase;
                $suit_case->medium_suitcase_bags = $request->medium_suitcase;
                $suit_case->large_suitcase_bags = $request->large_suitcase;
                $suit_case->save();
            }


            $trunk = Trunk::where('booking_id', $request->booking_id)->first();
            if($trunk)
            {
                $trunk->iron_wooden_trunk_small = $request->iron_wooden_trunk_small;
                $trunk->iron_wooden_trunk_medium = $request->iron_wooden_trunk_medium;
                $trunk->iron_wooden_trunk_big = $request->iron_wooden_trunk_big;
                $trunk->save();
            }
            else
            {
                $trunk = new Trunk();
                $trunk->booking_id = $request->booking_id;
                $trunk->iron_wooden_trunk_small = $request->iron_wooden_trunk_small;
                $trunk->iron_wooden_trunk_medium = $request->iron_wooden_trunk_medium;
                $trunk->iron_wooden_trunk_big = $request->iron_wooden_trunk_big;
                $trunk->save();
            }


            $vehicle = Vehicle::where('booking_id', $request->booking_id)->first();
            if($vehicle)
            {
                $vehicle->cycle = $request->cycle;
                $vehicle->scooty = $request->scooty;
                $vehicle->bike = $request->bike;
                $vehicle->car = $request->car;
                $vehicle->save();
            }
            else
            {
                $vehicle = new Vehicle();
                $vehicle->booking_id = $request->booking_id;
                $vehicle->cycle = $request->cycle;
                $vehicle->scooty = $request->scooty;
                $vehicle->bike = $request->bike;
                $vehicle->car = $request->car;
                $vehicle->save();
            }


            $gym_equipment = GymEquipment::where('booking_id', $request->booking_id)->first();
            if($gym_equipment)
            {
                $gym_equipment->exercise_cycle = $request->exercise_cycle;
                $gym_equipment->treadmill = $request->treadmil;
                $gym_equipment->weights_dumbbells = $request->dumbbells;
                $gym_equipment->save();
            }
            else
            {
                $gym_equipment = new GymEquipment();
                $gym_equipment->booking_id = $request->booking_id;
                $gym_equipment->exercise_cycle = $request->exercise_cycle;
                $gym_equipment->treadmill = $request->treadmil;
                $gym_equipment->weights_dumbbells = $request->dumbbells;
                $gym_equipment->save();
            }


            $music_instrument = MusicIntrument::where('booking_id', $request->booking_id)->first();
            if($music_instrument)
            {
                $music_instrument->piano = $request->piano;
                $music_instrument->guitar = $request->guitar;
                $music_instrument->veena = $request->veena;
                $music_instrument->tabla = $request->tabla;
                $music_instrument->drums = $request->drums;
                $music_instrument->save();
            }
            else
            {
                $music_instrument = new MusicIntrument();
                $music_instrument->booking_id = $request->booking_id;
                $music_instrument->piano = $request->piano;
                $music_instrument->guitar = $request->guitar;
                $music_instrument->veena = $request->veena;
                $music_instrument->tabla = $request->tabla;
                $music_instrument->drums = $request->drums;
                $music_instrument->save();
            }


            $plant = Plant::where('booking_id', $request->booking_id)->first();
            if($plant)
            {
                $plant->small_plants = $request->small_plants;
                $plant->medium_plants = $request->medium_plants;
                $plant->big_plants = $request->big_plants;
                $plant->save();
            }
            else
            {
                $plant = new Plant();
                $plant->booking_id = $request->booking_id;
                $plant->small_plants = $request->small_plants;
                $plant->medium_plants = $request->medium_plants;
                $plant->big_plants = $request->big_plants;
                $plant->save();
            }


            $invertor = Invertor::where('booking_id', $request->booking_id)->first();
            if($invertor)
            {
                $invertor->invertor = $request->invertor;
                $invertor->save();
            }
            else
            {
                $invertor = new Invertor();
                $invertor->booking_id = $request->booking_id;
                $invertor->invertor = $request->invertor;
                $invertor->save();
            }


            DB::commit();
            return redirect()->route('create_booking', ['tab' => "4", 'company_id' => $request->company_id, 'booking_id' => $request->booking_id])->with('success', 'Booking successfully created.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = $this->_repo->show($id);

        if ($data == null) {
            abort(404);
        }

        return view($this->_directory . '.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Tab3Request $request, $company, $booking_id)
    {
        // Get IDs from the request
        $sofaId = $request->query('sofa_id');
        $bedId = $request->query('bed_id');
        $materessId = $request->query('materess_id');
        $almirahId = $request->query('almirah_id');
        $chairId = $request->query('chair_id');
        $tableId = $request->query('table_id');
        $othersId = $request->query('others_id');
        $tvId = $request->query('tv_id');
        $fridgeId = $request->query('fridge_id');
        $acId = $request->query('ac_id');
        $computerId = $request->query('computer_id');
        $homeutilityId = $request->query('homeutility_id');
        $bathroomutilityId = $request->query('bathroomutility_id');
        $kitchenutilityId = $request->query('kitchenutility_id');
        $cartoonId = $request->query('cartoon_id');
        $gunnybagId = $request->query('gunnybag_id');
        $suitcaseId = $request->query('suitcase_id');
        $trunkId = $request->query('trunk_id');
        $vehicleId = $request->query('vehicle_id');
        $gymEquipmentId = $request->query('gym_equipment_id');
        $musicalInstrumentId = $request->query('musical_instrument_id');
        $plantId = $request->query('plant_id');
        $invertorId = $request->query('invertor_id');

        $data = new \stdClass();

        $data->sofa = FurnitureSofa::find($sofaId);
        $data->bed = FurnitureBed::find($bedId);
        $data->materess = FurnitureMateress::find($materessId);
        $data->almirah = FurnitureAlmirah::find($almirahId);
        $data->chair = FurnitureChair::find($chairId);
        $data->table = FurnitureTable::find($tableId);
        $data->others = FurnitureOthers::find($othersId);
        $data->tv = AppliancesTV::find($tvId);
        $data->ac = AppliancesAC::find($acId);
        $data->fridge = AppliancesFridge::find($fridgeId);
        $data->computer = AppliancesComputer::find($computerId);
        $data->homeutility = AppliancesHomeUtility::find($homeutilityId);
        $data->bathroomutility = BathroomUtility::find($bathroomutilityId);
        $data->kitchenutility = KitchenUtility::find($kitchenutilityId);
        $data->cartoon = Cartoon::find($cartoonId);
        $data->gunnybag = GunnyBag::find($gunnybagId);
        $data->suitcase = Suitcase::find($suitcaseId);
        $data->trunk = Trunk::find($trunkId);
        $data->vehicle = Vehicle::find($vehicleId);
        $data->gym_equipment = GymEquipment::find($gymEquipmentId);
        $data->plant = Plant::find($plantId);
        $data->musical_instrument = MusicIntrument::find($musicalInstrumentId);
        $data->invertor = Invertor::find($invertorId);
//   dump($data->carton);

        if (!$data->sofa || !$data->bed || !$data->materess || !$data->almirah || !$data->chair || !$data->table || !$data->others) {
            abort(404);
        }

        // Return view with the combined data object
        return view('auth.pages.bookings.new_bookings.edit_booking.tab3', compact('data', 'company', 'booking_id'));
    }




    /**
     * Update the specified resource in storage.
     *
     * @param Request Validation $validation
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {


        DB::transaction(function () use ($request) {
            $furnitire_sofa = FurnitureSofa::find($request->sofa_id);
            if ($furnitire_sofa) {
                $furnitire_sofa->booking_id = $request->booking_id;
                $furnitire_sofa->single_seater_sofa = $request->singleseatersofa;
                $furnitire_sofa->twoseatersofa = $request->twoseatersofa;
                $furnitire_sofa->threeseatersofa = $request->threeseatersofa;
                $furnitire_sofa->fourseatersofa = $request->fourseatersofa;
                $furnitire_sofa->fiveseatersofa = $request->fiveseatersofa;
                $furnitire_sofa->sixseatersofa = $request->sixseatersofa;
                $furnitire_sofa->reclinersofa = $request->reclinesofa;
                $furnitire_sofa->sofa_cum_bed = $request->sofacumbed;
                $furnitire_sofa->l_shape_sofa = $request->lshapesofa;
                $furnitire_sofa->puffy = $request->puffy;
                $furnitire_sofa->settee = $request->settee;
                $furnitire_sofa->save();
            }

            $furnitire_bed = FurnitureBed::find($request->bed_id);
            if ($furnitire_bed) {
                $furnitire_bed->double_bed_dismantallable = $request->doublebed_d;
                $furnitire_bed->double_bed_non_dismantallable = $request->doublebed_n;
                $furnitire_bed->single_bed_dismantallable = $request->singlebed_d;
                $furnitire_bed->single_bed_non_dismantallable = $request->singlebed_n;
                $furnitire_bed->bunk_bed = $request->bunkbed;
                $furnitire_bed->folding_cot = $request->foldingcot;
                $furnitire_bed->diwan = $request->diwan;
                $furnitire_bed->hospital_bed = $request->hospitalbed;
                $furnitire_bed->diwan_cum_bed = $request->deewancumbed;
                $furnitire_bed->baby_bed = $request->babybed;
                $furnitire_bed->cradle = $request->cradle;
                $furnitire_bed->save();
            }

            $furnitire_materess = FurnitureMateress::find($request->materess_id);
            $furnitire_materess->booking_id = $request->booking_id;
            $furnitire_materess->single_mattress_foldable = $request->singlemateress_f;
            $furnitire_materess->single_mattress_non_foldable = $request->singlemateress_n;
            $furnitire_materess->double_mattress_foldable = $request->doubleemateress_f;
            $furnitire_materess->double_mattress_non_foldable = $request->doubleemateress_n;
            $furnitire_materess->save();

            // $furnitire_almirah = FurnitureAlmirah::where('booking_id', $request->booking_id)->first();
            $furnitire_almirah = FurnitureAlmirah::find($request->almirah_id);
            $furnitire_almirah->booking_id = $request->booking_id;
            $furnitire_almirah->half_size_almirah = $request->halfsize_almirah;
            $furnitire_almirah->double_door_metal_almirah = $request->doubledoor_almirah_metal;
            $furnitire_almirah->double_door_wooden_almirah = $request->doubledoor_almirah_wooden;
            $furnitire_almirah->double_door_plastic_almirah = $request->doubledoor_almirah_plastic;
            $furnitire_almirah->sliding_door_almirah = $request->slidingdoor_almirah;
            $furnitire_almirah->triple_door_metal_almirah = $request->tripledoor_almirah_metal;
            $furnitire_almirah->triple_door_wooden_almirah = $request->tripledoor_almirah_wooden;
            $furnitire_almirah->four_door_metal_almirah = $request->fourdoor_almirah_metal;
            $furnitire_almirah->four_door_wooden_almirah = $request->fourdoor_almirah_wooden;
            $furnitire_almirah->five_door_metal_almirah = $request->fivedoor_almirah_metal;
            $furnitire_almirah->five_door_wooden_almirah = $request->fivedoor_almirah_wooden;
            $furnitire_almirah->small_chest_of_drawer = $request->drawerchest_small;
            $furnitire_almirah->medium_chest_of_drawer = $request->drawerchest_medium;
            $furnitire_almirah->cloth_wardrobe = $request->cloth_wardrobe;
            $furnitire_almirah->sliding_door_wardrobe = $request->sliding_wardrobe;
            $furnitire_almirah->save();

            // $furnitire_chair = FurnitureChair::where('booking_id', $request->booking_id)->first();
            $furnitire_chair =  FurnitureChair::find($request->chair_id);
            $furnitire_chair->booking_id = $request->booking_id;
            $furnitire_chair->plastic_chair = $request->plastic_chair;
            $furnitire_chair->dinning_table_chair = $request->dinning_chair;
            $furnitire_chair->office_chair = $request->office_chair;
            $furnitire_chair->computer_chair = $request->computer_chair;
            $furnitire_chair->rocking_chair = $request->rocking_chair;
            $furnitire_chair->bean_bag = $request->bean_bag;
            $furnitire_chair->puffy = $request->puffy_chair;
            $furnitire_chair->folding_chair = $request->folding_chair;
            $furnitire_chair->bench = $request->bench;
            $furnitire_chair->wooden_chair = $request->wooden_chair;
            $furnitire_chair->cane_chair = $request->cane_chair;
            $furnitire_chair->save();

            // $furnitire_table = FurnitureTable::where('booking_id', $request->booking_id)->first();
            $furnitire_table = FurnitureTable::find($request->table_id);
            $furnitire_table->booking_id = $request->booking_id;
            $furnitire_table->office_table = $request->office_table;
            $furnitire_table->study_table = $request->study_table;
            $furnitire_table->computer_table = $request->computer_table;
            $furnitire_table->center_table = $request->center_table;
            $furnitire_table->teapoy_table = $request->teapoy_table;
            $furnitire_table->dinning_table = $request->dinning_table;
            $furnitire_table->bed_side_table = $request->bedside_table;
            $furnitire_table->side_table = $request->side_table;
            $furnitire_table->corner_table = $request->corner_table;
            $furnitire_table->folding_table_small = $request->folding_table_small;
            $furnitire_table->folding_table_big = $request->folding_table_big;
            $furnitire_table->console_table = $request->console_table;
            $furnitire_table->plastic_table = $request->plastic_table;
            $furnitire_table->save();

            // $furnitire_others = FurnitureOthers::where('booking_id', $request->booking_id)->first();
            $furnitire_others =  FurnitureOthers::find($request->others_id);
            $furnitire_others->booking_id = $request->booking_id;
            $furnitire_others->wall_unit = $request->wall_unit;
            $furnitire_others->tv_unit = $request->tv_unit;
            $furnitire_others->small_bookshelf = $request->bookshelf_small;
            $furnitire_others->big_bookshelf = $request->bookshelf_big;
            $furnitire_others->crockery_unit = $request->crockery_unit;
            $furnitire_others->glass_showcase = $request->crockery_glass_showcase;
            $furnitire_others->showcase = $request->showcase;
            $furnitire_others->marble_mandir_big = $request->marble_mandir_big;
            $furnitire_others->marble_mandir_medium = $request->marble_mandir_medium;
            $furnitire_others->wooden_mandir = $request->wooden_mandir;
            $furnitire_others->dressing_table = $request->dressing_table;
            $furnitire_others->shoe_rack = $request->shoe_rack;
            $furnitire_others->bar_unit = $request->bar_unit;
            $furnitire_others->mirror = $request->mirror;
            $furnitire_others->corner_stand = $request->corner_stand;
            $furnitire_others->bar_trolley = $request->bar_trolley;
            $furnitire_others->file_rack = $request->file_rack;
            $furnitire_others->save();

            // $appliances_tv = AppliancesTV::where('booking_id', $request->booking_id)->first();
            $appliances_tv =  AppliancesTV::find($request->tv_id);
            $appliances_tv->booking_id = $request->booking_id;
            $appliances_tv->up_to_28 = $request->upto_28;
            $appliances_tv->from_29_to_43 = $request->from_29_43;
            $appliances_tv->from_49_to_55 = $request->from_49_55;
            $appliances_tv->above_55 = $request->above_55;
            $appliances_tv->home_theater = $request->home_theater;
            $appliances_tv->save();

            // $appliances_fridge = AppliancesFridge::where('booking_id', $request->booking_id)->first();
            $appliances_fridge = AppliancesFridge::find($request->fridge_id);
            $appliances_fridge->booking_id = $request->booking_id;
            $appliances_fridge->mini_fridge = $request->mini_fridge;
            $appliances_fridge->upto_80_ltrs = $request->small_80_liter;
            $appliances_fridge->medium_300_ltrs = $request->medium_300_liter;
            $appliances_fridge->upto_400_ltrs = $request->large_400_liter;
            $appliances_fridge->above_450 = $request->large_450_liter;
            $appliances_fridge->save();

            // $appliances_ac = AppliancesAC::where('booking_id', $request->booking_id)->first();
            $appliances_ac =  AppliancesAC::find($request->ac_id);
            $appliances_ac->booking_id = $request->booking_id;
            $appliances_ac->ac_split = $request->ac_split;
            $appliances_ac->ac_window = $request->ac_window;
            $appliances_ac->ac_tower = $request->ac_tower;
            $appliances_ac->cooler = $request->cooler;
            $appliances_ac->ceiling_fan = $request->ceiling_fan;
            $appliances_ac->table_fan = $request->table_fan;
            $appliances_ac->save();

            // $appliances_computer = AppliancesComputer::where('booking_id', $request->booking_id)->first();
            $appliances_computer = AppliancesComputer::find($request->computer_id);
            $appliances_computer->booking_id = $request->booking_id;
            $appliances_computer->computer = $request->computer;
            $appliances_computer->printer = $request->printer;
            $appliances_computer->scanner = $request->scanner;
            $appliances_computer->save();

            // $appliances_home_utility = AppliancesHomeUtility::where('booking_id', $request->booking_id)->first();
            $appliances_home_utility = AppliancesHomeUtility::find($request->homeutility_id);
            $appliances_home_utility->booking_id = $request->booking_id;
            $appliances_home_utility->swing_machine = $request->swing_machine;
            $appliances_home_utility->vacuum_cleaner = $request->vaccum_cleaner;
            $appliances_home_utility->lamp = $request->lamp;
            $appliances_home_utility->iron_board = $request->iron_board;
            $appliances_home_utility->dish_antenna = $request->dish_antenna;
            $appliances_home_utility->decorative_items = $request->decorative_items;
            $appliances_home_utility->mirror_big = $request->mirror_big;
            $appliances_home_utility->ladder = $request->ladder;
            $appliances_home_utility->save();

            // $bathroom_utility = BathroomUtility::where('booking_id', $request->booking_id)->first();
            $bathroom_utility = BathroomUtility::find($request->bathroomutility_id);
            $bathroom_utility->booking_id = $request->booking_id;
            $bathroom_utility->washing_machine = $request->washing_machine;
            $bathroom_utility->bucket = $request->bucket;
            $bathroom_utility->tub = $request->tub;
            $bathroom_utility->geyser = $request->geyser;
            $bathroom_utility->bathtub = $request->bathtub;
            $bathroom_utility->water_drum = $request->water_drum;
            $bathroom_utility->save();

            // $kitchen_utility = KitchenUtility::where('booking_id', $request->booking_id)->first();
            $kitchen_utility = KitchenUtility::find($request->kitchenutility_id);
            $kitchen_utility->booking_id = $request->booking_id;
            $kitchen_utility->kitchen_trolley = $request->kitchen_trolly;
            $kitchen_utility->kitchen_wall_unit = $request->kitchen_wall_unit;
            $kitchen_utility->gas_stove = $request->gas_stove;
            $kitchen_utility->kitchen_rack = $request->kitchen_rack;
            $kitchen_utility->cooking_range = $request->cooking_range;
            $kitchen_utility->gas_cylinder = $request->gas_cylinder;
            $kitchen_utility->microwave_otg = $request->microwave;
            $kitchen_utility->water_purifier = $request->water_purifier;
            $kitchen_utility->dishwasher = $request->dish_washer;
            $kitchen_utility->exhaust_fan = $request->exhaust_fan;
            $kitchen_utility->chimney = $request->chimney;
            $kitchen_utility->save();

            // $cartoon = Cartoon::where('booking_id', $request->booking_id)->first();
            $cartoon = Cartoon::find($request->cartoon_id);
            $cartoon->booking_id = $request->booking_id;
            $cartoon->self_packed_boxes = $request->self_packed_box;
            $cartoon->company_carton_boxes = $request->company_packed_box;
            $cartoon->save();

            // $gunny_bag = GunnyBag::where('booking_id', $request->booking_id)->first();
            $gunny_bag =  GunnyBag::find($request->gunnybag_id);
            $gunny_bag->booking_id = $request->booking_id;
            $gunny_bag->self_packed_bags = $request->self_packed_bag;
            $gunny_bag->company_gunny_bags = $request->company_packed_bag;
            $gunny_bag->self_packed_jumbo_plastic_bags = $request->self_packed_jumboo_bag;
            $gunny_bag->save();

            // $suit_case = Suitcase::where('booking_id', $request->booking_id)->first();
            $suit_case =  Suitcase::find($request->suitcase_id);
            $suit_case->booking_id = $request->booking_id;
            $suit_case->small_suitcase_bags = $request->small_suitcase;
            $suit_case->medium_suitcase_bags = $request->medium_suitcase;
            $suit_case->large_suitcase_bags = $request->large_suitcase;
            $suit_case->save();

            // $trunk = Trunk::where('booking_id', $request->booking_id)->first();
            $trunk =  Trunk::find($request->trunk_id);
            $trunk->booking_id = $request->booking_id;
            $trunk->iron_wooden_trunk_small = $request->iron_wooden_trunk_small;
            $trunk->iron_wooden_trunk_medium = $request->iron_wooden_trunk_medium;
            $trunk->iron_wooden_trunk_big = $request->iron_wooden_trunk_big;
            $trunk->save();

            // $vehicle = Vehicle::where('booking_id', $request->booking_id)->first();
            $vehicle =  Vehicle::find($request->vehicle_id);
            $vehicle->booking_id = $request->booking_id;
            $vehicle->cycle = $request->cycle;
            $vehicle->scooty = $request->scooty;
            $vehicle->bike = $request->bike;
            $vehicle->car = $request->car;
            $vehicle->save();

            // $gym_equipment = GymEquipment::where('booking_id', $request->booking_id)->first();
            $gym_equipment =  GymEquipment::find($request->gym_equipment_id);
            $gym_equipment->booking_id = $request->booking_id;
            $gym_equipment->exercise_cycle = $request->exercise_cycle;
            $gym_equipment->treadmill = $request->treadmil;
            $gym_equipment->weights_dumbbells = $request->dumbbells;
            $gym_equipment->save();

            // $music_instrument = MusicIntrument::where('booking_id', $request->booking_id)->first();
            $music_instrument =  MusicIntrument::find($request->musical_instrument_id);
            $music_instrument->booking_id = $request->booking_id;
            $music_instrument->piano = $request->piano;
            $music_instrument->guitar = $request->guitar;
            $music_instrument->veena = $request->veena;
            $music_instrument->tabla = $request->tabla;
            $music_instrument->drums = $request->drums;
            $music_instrument->save();

            // $plant = Plant::where('booking_id', $request->booking_id)->first();
            $plant =  Plant::find($request->plant_id);
            $plant->booking_id = $request->booking_id;
            $plant->small_plants = $request->small_plants;
            $plant->medium_plants = $request->medium_plants;
            $plant->big_plants = $request->big_plants;
            $plant->save();

            // $invertor = Invertor::where('booking_id', $request->booking_id)->first();
            $invertor =  Invertor::find($request->invertor_id);
            $invertor->booking_id = $request->booking_id;
            $invertor->invertor = $request->invertor;
            $invertor->save();

        });
        return redirect()->route('bookings.preview', ['company_id' => $request->company_id, 'booking_id' => $request->booking_id])->with('success', 'Updated succesfully');

        try {
            $this->_repo->update($id, Tab3Dto::fromRequest($request->validated()));
            return redirect()->route('bookings.preview', ['company_id' => $request->company_id, 'booking_id' => $request->booking_id])->with('success', 'Updated succesfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage(); // Get the exception message
                return redirect()->route('tab3s.edit')->with('error', $message);
            } else {
                return redirect()->route('tab3s.edit')->with('error', 'Something went wrong..');
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $this->_repo->destroy($id);
            return redirect()->route($this->_route . '.index')->with('success', 'Deleted succesfully');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage(); // Get the exception message
                return redirect()->route($this->_route . '.index')->with('error', $message);
            } else {
                return redirect()->route($this->_route . '.index')->with('error', 'Something went wrong..');
            }
        }
    }
}
