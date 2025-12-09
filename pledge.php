<?php
require_once "config.php";

// Define the comprehensive map of pledge values to their Category Title AND their display Title.
// This replaces the old $full_pledge_map.
$pledge_titles = [
    // Waste Management
    'reusable_bag' => ['category' => 'Waste Management', 'title' => 'Use Reusable Bags'],
    'segregation' => ['category' => 'Waste Management', 'title' => 'Practice Waste Segregation'],
    'tumbler' => ['category' => 'Waste Management', 'title' => 'Carry a Reusable Tumbler'],
    'recycle_e_waste' => ['category' => 'Waste Management', 'title' => 'Properly Recycle E-Waste'],
    'reduce_paper' => ['category' => 'Waste Management', 'title' => 'Reduce Paper Consumption'],
    
    // Energy Efficiency
    'unplug' => ['category' => 'Energy Efficiency', 'title' => 'Unplug Appliances'],
    'fan' => ['category' => 'Energy Efficiency', 'title' => 'Choose Fan Over AC'],
    'led' => ['category' => 'Energy Efficiency', 'title' => 'Switch to LED Bulbs'],
    'natural_light' => ['category' => 'Energy Efficiency', 'title' => 'Maximize Natural Light'],
    'fridge_efficiency' => ['category' => 'Energy Efficiency', 'title' => 'Optimize Fridge Efficiency'],
    
    // Water & Resources
    'leak_fix' => ['category' => 'Water & Resources', 'title' => 'Fix Leaks Immediately'],
    'local_food' => ['category' => 'Water & Resources', 'title' => 'Choose Local Produce'],
    'plant' => ['category' => 'Water & Resources', 'title' => 'Plant a Tree/Endemic Plant'],
    'short_showers' => ['category' => 'Water & Resources', 'title' => 'Take Shorter Showers'],
    'water_plants_wisely' => ['category' => 'Water & Resources', 'title' => 'Water Plants Wisely'],

    // Consumption & Community
    'no_straws' => ['category' => 'Consumption & Community', 'title' => 'Reject Single-Use Plastics'],
    'support_local' => ['category' => 'Consumption & Community', 'title' => 'Support Local Businesses'],
    'community_cleanup' => ['category' => 'Consumption & Community', 'title' => 'Join a Community Cleanup'],
    'repair_instead_of_replace' => ['category' => 'Consumption & Community', 'title' => 'Adopt Repair, Don\'t Replace'],
    'digital_cleanup' => ['category' => 'Consumption & Community', 'title' => 'Perform a Digital Cleanup'],
    
    // Sustainable Transport
    'walk_or_bike' => ['category' => 'Sustainable Transport', 'title' => 'Walk, Bike, or Use Public Transport'],
    'maintain_vehicle' => ['category' => 'Sustainable Transport', 'title' => 'Maintain Vehicle Emissions'],
    'carpool' => ['category' => 'Sustainable Transport', 'title' => 'Commit to Carpooling'],
    
    // Food Sustainability
    'reduce_meat' => ['category' => 'Food Sustainability', 'title' => 'Eat One Meatless Meal Per Week'],
    'compost_scraps' => ['category' => 'Food Sustainability', 'title' => 'Start Composting Food Scraps'],
    'waste_less_food' => ['category' => 'Food Sustainability', 'title' => 'Reduce Household Food Waste'],
    
    // Advocacy & Education
    'teach_others' => ['category' => 'Advocacy & Education', 'title' => 'Share Eco-Friendly Tips'],
    'stay_informed' => ['category' => 'Advocacy & Education', 'title' => 'Stay Informed on Local Issues'],
    'support_orgs' => ['category' => 'Advocacy & Education', 'title' => 'Support an Eco-Organization'],
    
    // Home & Gardening
    'start_herb_garden' => ['category' => 'Home & Gardening', 'title' => 'Start a Home Garden'],
    'use_natural_pesticides' => ['category' => 'Home & Gardening', 'title' => 'Use Natural Pest Control'],
    'grow_native' => ['category' => 'Home & Gardening', 'title' => 'Grow Native Plants'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Green Pledge</title>
    <link rel="stylesheet" href="pledge.css"> 
</head>
<body>

    <section class="hero">
        <h1>🌱 Our Pledge for a Greener Pilipinas 🇵🇭</h1>
        <p>Inspired by the spirit of Bayanihan, every single action, no matter how small, contributes to a stronger, more resilient community. Choose your commitment today.</p>

        </section>

    <form id="green-pledge-form" action="save_pledge.php" method="POST" onsubmit="return validatePledges()">

        <section id="pledge-form-section" class="storytelling">
            <div class="stories-grid pledge-container">

                <div class="pledge-category">
                    <h2>Waste Management</h2>
                    <ul>
                        <li><input type="checkbox" name="pledges[]" value="reusable_bag" id="p1"> <label for="p1">Commit to bringing a <strong>reusable bag</strong> for all grocery trips.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="segregation" id="p2"> <label for="p2">Practice proper <strong>segregation</strong> (recyclable, compostable, residual).</label></li>
                        <li><input type="checkbox" name="pledges[]" value="tumbler" id="p3"> <label for="p3">Avoid buying water bottles by carrying my own <strong>reusable tumbler</strong>.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="recycle_e_waste" id="p4"> <label for="p4">Properly dispose of <strong>e-waste</strong> (old gadgets, batteries) at designated centers.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="reduce_paper" id="p5"> <label for="p5">Switch to digital receipts and reduce paper consumption at home and work.</label></li>
                    </ul>
                </div>

                <div class="pledge-category">
                    <h2>Energy Efficiencies</h2>
                    <ul>
                        <li><input type="checkbox" name="pledges[]" value="unplug" id="p6"> <label for="p6"><strong>Unplug chargers and appliances</strong> when not in use.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="fan" id="p7"> <label for="p7">Choose a <strong>fan over air conditioning</strong> whenever possible to cool my space.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="led" id="p8"> <label for="p8">Switch to <strong>energy-efficient LED bulbs</strong> at home.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="natural_light" id="p9"> <label for="p9">Maximize use of natural daylight and ventilation before turning on lights/AC.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="fridge_efficiency" id="p10"> <label for="p10">Ensure my refrigerator and freezer are kept efficiently full and seals are clean.</label></li>
                    </ul>
                </div>

                <div class="pledge-category">
                    <h2>Water & Resources</h2>
                    <ul>
                        <li><input type="checkbox" name="pledges[]" value="leak_fix" id="p11"> <label for="p11"><strong>Fix leaky faucets or pipes</strong> immediately to conserve water.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="local_food" id="p12"> <label for="p12">Choose <strong>local, sustainably grown produce</strong> when shopping.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="plant" id="p13"> <label for="p13">Pledge to <strong>plant one tree</strong> or endemic plant this year.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="short_showers" id="p14"> <label for="p14">Take shorter showers (5-7 minutes) and turn off the tap while brushing teeth.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="water_plants_wisely" id="p15"> <label for="p15">Water plants in the early morning or evening to reduce evaporation.</label></li>
                    </ul>
                </div>
                
                <div class="pledge-category">
                    <h2>Consumption & Community</h2>
                    <ul>
                        <li><input type="checkbox" name="pledges[]" value="no_straws" id="p16"> <label for="p16">Reject <strong>single-use plastics</strong> (straws, cutlery, sachets) when offered.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="support_local" id="p17"> <label for="p17">Support local businesses and eco-friendly products, embracing <strong>mura na, tama pa</strong>.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="community_cleanup" id="p18"> <label for="p18">Participate in at least <strong>one community cleanup or tree-planting</strong> event this year.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="repair_instead_of_replace" id="p19"> <label for="p19">Adopt a <strong>'Repair, Don't Replace'</strong> mindset for clothing and broken items.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="digital_cleanup" id="p20"> <label for="p20">Perform a <strong>Digital Cleanup</strong> to delete old files and reduce data center energy use.</label></li>
                    </ul>
                </div>
                
                <div class="pledge-category">
                    <h2>Sustainable Transport</h2>
                    <ul>
                        <li><input type="checkbox" name="pledges[]" value="walk_or_bike" id="p23"> <label for="p23">Walk, bike, or use public transportation whenever feasible.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="maintain_vehicle" id="p24"> <label for="p24">Ensure my vehicle is properly tuned and maintained to minimize emissions.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="carpool" id="p25"> <label for="p25">Carpool with colleagues or friends at least once a week.</label></li>
                    </ul>
                </div>
                
                <div class="pledge-category">
                    <h2>Food Sustainability</h2>
                    <ul>
                        <li><input type="checkbox" name="pledges[]" value="reduce_meat" id="p26"> <label for="p26">Commit to at least one meatless meal per week.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="compost_scraps" id="p27"> <label for="p27">Turn my food scraps into compost for gardening.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="waste_less_food" id="p28"> <label for="p28">Be mindful of portion sizes and reduce household food waste.</label></li>
                    </ul>
                </div>
                
                <div class="pledge-category">
                    <h2>Advocacy & Education</h2>
                    <ul>
                        <li><input type="checkbox" name="pledges[]" value="teach_others" id="p29"> <label for="p29">Share eco-friendly tips with family and friends.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="stay_informed" id="p30"> <label for="p30">Stay informed about local environmental issues and policy changes.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="support_orgs" id="p31"> <label for="p31">Support a  Philippine environmental organization(volunteer or donate).</label></li>
                    </ul>
                </div>
                
                <div class="pledge-category">
                    <h2>Home & Gardening</h2>
                    <ul>
                        <li><input type="checkbox" name="pledges[]" value="start_herb_garden" id="p32"> <label for="p32">Start a small herb or vegetable garden at home.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="use_natural_pesticides" id="p33"> <label for="p33">Use natural or organic methods to control pests instead of harsh chemicals.</label></li>
                        <li><input type="checkbox" name="pledges[]" value="grow_native" id="p34"> <label for="p34">Grow plants that are native or endemic to the Philippines to support local ecology.</label></li>
                    </ul>
                </div>

            </div>
            
            <div class="commitment-area">
                <h2>Formalize Your Commitment</h2>
                
                <div class="form-group">
                    <input type="text" name="name" placeholder="Your Name or Barangay (e.g., Maria R. or Brgy. San Jose)" required>
                </div>
                
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email (Optional, for updates)">
                </div>
                
                <div class="form-group commitment-check" style="margin-top: 25px;">
                    <input type="hidden" name="is_public" value="1"> 
                    <input type="checkbox" id="public-confirm" name="is_public_checkbox" value="0">
                    <label for="public-confirm" style="font-size: 0.95em; color: #a8a8a8;">Keep my name private on the Recent Eco-Actionists list.</label>
                </div>
                
                <div class="form-group commitment-check">
                    <input type="checkbox" id="commit-confirm" required>
                    <label for="commit-confirm">I confirm that I will adopt at least <strong>three</strong> of the above actions starting today.</label>
                </div>
                
                <button type="submit" class="pledge-button">MAKE THE PLEDGE</button>
            
                <?php
                // PHP to count and display total pledges
                $count_sql = "SELECT COUNT(pledge_id) AS total_pledges FROM green_pledges";
                $count_result = $conn->query($count_sql);
                $total_pledges = 0;
                if ($count_result && $row = $count_result->fetch_assoc()) {
                    $total_pledges = $row['total_pledges'];
                }
                ?>
                
                <p class="pledge-counter"><strong>Join the movement:</strong> [<?php echo number_format($total_pledges); ?>] Pledges Made So Far!</p>
            </div>

            <div class="recent-pledges">
                <h3>Recent Eco-Actionists</h3>
                <div class="pledge-list">
                <?php
                // PHP to fetch and display the last 10 public records
                $display_sql = "SELECT name, pledge_date, pledge_details FROM green_pledges WHERE is_public = 1 AND pledge_details != '' ORDER BY pledge_date DESC LIMIT 10";
                $display_result = $conn->query($display_sql);

                if ($display_result && $display_result->num_rows > 0) {
                    while($row = $display_result->fetch_assoc()) {
                        $date = new DateTime($row['pledge_date']);
                        $time_ago = $date->format('M j, Y'); 
                        $pledges_text = htmlspecialchars($row['pledge_details']);
                        
                        // Format the individual pledge items for display
                        $pledge_items = explode(", ", $pledges_text);
                        $formatted_pledges = '';
                        $pledge_items = array_filter($pledge_items); 
                        
                        if (!empty($pledge_items)) {
                            $formatted_pledges .= '<ul>';
                            foreach ($pledge_items as $item) {
                                $item = trim($item);
                                
                                // 1. Map the raw pledge value to its category AND friendly title
                                $details = $pledge_titles[$item] ?? ['category' => 'General Pledge', 'title' => 'Unknown Pledge'];

                                // 2. Use the friendly title for display
                                $display_item_title = $details['title']; 
                                
                                // 3. Use the category name
                                $category = $details['category']; 
                                
                                // 4. Display with category title and friendly pledge title
                                $formatted_pledges .= '<li><span class="category-name">' . $category . '</span>: ' . $display_item_title . '</li>';
                            }
                            $formatted_pledges .= '</ul>';
                        } else {
                            $formatted_pledges = '<p>Pledged commitment, details unavailable.</p>';
                        }
                        
                        // Check for anonymous name before display
                        $display_name = empty($row['name']) ? 'An Eco-Actionist' : htmlspecialchars($row['name']);
                        
                        echo '<div class="recent-pledge-card">';
                        echo '<p class="pledge-header"><strong>' . $display_name . '</strong> pledged on ' . $time_ago . '</p>';
                        echo '<div class="pledge-details">' . $formatted_pledges . '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>Be the first to take the Green Pledge!</p>';
                }
                ?>
                </div>
            </div>
        </section>

    </form> 
    <footer>
        <p>&copy; 2025 Eco Action | Designed for sustainability</p>
    </footer>

    <script>
        function validatePledges() {
            var checkboxes = document.querySelectorAll('input[name="pledges[]"]:checked');
            var publicCheckbox = document.getElementById('public-confirm');
            var publicHidden = document.querySelector('input[name="is_public"][type="hidden"]');
            
            // 1. Minimum three pledges validation
            if (checkboxes.length < 3) {
                alert("Please select at least three (3) green actions before making your formal commitment!");
                return false; // Prevent form submission
            }
            
            // 2. Public/Private Logic
            // If the "Keep private" checkbox is checked, set the hidden field value to 0.
            // If unchecked, the hidden field remains at its default value of 1.
            if (publicCheckbox.checked) {
                publicHidden.value = '0';
            } else {
                publicHidden.value = '1';
            }

            // Remove the name from the visible checkbox so only the hidden field sends the final 'is_public' value
            publicCheckbox.name = ""; 
            
            return true; // Allow form submission
        }

        // --- NEW JAVASCRIPT BLOCK FOR SUCCESS ALERT ---
        
        // Check URL for success flag and show alert after page reloads
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('alert') === 'success') {
            alert("🎉 PLEDGE SUCCESSFUL! Thank you for taking the Green Pledge. Your commitment inspires us all.");
            
            // OPTIONAL: Remove the URL parameter after showing the alert
            // This prevents the alert from showing on subsequent manual refreshes
            history.replaceState(null, '', window.location.pathname);
        }
    </script>

<?php 
// CLOSE the database connection safely after everything is done on the page
if (isset($conn)) {
    $conn->close();
}
?>
</body>
</html>