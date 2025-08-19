<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Satisfaction Survey</title>
    <style>
        /* Basic CSS for the form to match the design */
        body { font-family: sans-serif; padding: 20px; }
        .survey-container { max-width: 800px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        .header { text-align: center; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 8px; box-sizing: border-box; }
        .rating-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .rating-table th, .rating-table td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        .rating-table th { background-color: #f2f2f2; }
        .staff-list { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; }
        .staff-item { text-align: center; cursor: pointer; padding: 10px; border: 2px solid transparent; border-radius: 8px; }
        .staff-item.selected { border-color: #3490dc; }
        .staff-item img { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; }
        .staff-item span { display: block; margin-top: 5px; }
        .btn-submit { background-color: #4CAF50; color: white; padding: 10px 20px; border: none; cursor: pointer; width: 30%; font-size: 16px; border-radius: 5px; text-align: center; display: block; margin: 10px auto; }
    </style>
</head>
<body>
    <div class="survey-container">
        <div class="header" style="text-align: left;">
            <image src="{{ asset('storage/logo/logo-with-seal.png') }}" alt="Logo" style="width: 200px; height: auto; margin-bottom: 10px;"> &nbsp;&nbsp;
            <image src="{{ asset('storage/logo/hrdo_logo.png') }}" alt="Logo" style="width: 80px; height: auto; margin-bottom: 10px;">
            <h5 style="padding: 20px 0px 0px 0px; margin: 0;">HUMAN RESOURCE DEVELPOMENT OFFICE</h5>
            <h3 style="padding: 5px 0px 0px 0px; margin: 0;">CUSTOMER SATISFACTION SURVEY</h3>
            <p style="font-size: small; padding: 5px 0px 0px 0px; margin: 0;">Please help us to improve our service by completing this survey. We value you as a customer and would appreciate your feedback. <br> (Tulungan ninyo kaming mapabuti ang aming serbisyo sa pagsagot ng survey na ito. Pinahahalagahan namin kayo at ikalulugod namin and inyong mga puna.)</p>
        </div>

        @if(session('success'))
            <div id="success-message" style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('survey.submit') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="date">Date/Petsa:</label>
                <input type="date" id="date" name="date" value="{{ old('date') }}" required>
                @error('date') <div style="color: red;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="service_received">Service/s Received/ Serbisyong Natanggap:</label>
                <input type="text" id="service_received" name="service_received" value="{{ old('service_received') }}" required>
                @error('service_received') <div style="color: red;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Attended by/ Inasikaso ni:</label>
                <p style="font-size: 0.9em; color: #666; padding: 0; margin: 0;">Please select the staff who assisted you.</p>
                @error('staff') <div style="color: red;">{{ $message }}</div> @enderror
                <div class="staff-list">
                    @foreach($staffs as $staff)
                        <label for="staff_{{ $staff->id }}" class="staff-item">
                            <input type="radio" id="staff_{{ $staff->id }}" name="staff_id" value="{{ $staff->id }}" style="display: none;">
                            @if($staff->profile_picture)
                                <img src="{{ asset('storage/' . $staff->avatar) }}" alt="{{ $staff->name }}">
                            @else
                                <img src="{{ $staff->getAvatarUrl() }}" alt="{{ $staff->name }}">
                            @endif
                            <span>{{ $staff->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label>Please Rate our services and check the appropriate box:</label>
                <p style="font-size: 0.9em; color: #666;padding: 0; margin: 0;">(Maari pong bigyan ng marka and aming serbisyo at i-tsek and kaukulang kahon)</p>
                <table class="rating-table">
                    <thead>
                        <tr>
                            <th></th>
                            <th><p style="padding: 0; margin: 0;">Very Dissatisfied</p><p style="font-size: x-small;padding: 0; margin: 0;">(Lubhang 'Di Nasiyahan)</p></th>
                            <th><p style="padding: 0; margin: 0;">Dissatisfied</p><p style="font-size: x-small;padding: 0; margin: 0;">('Di Nasiyahan)</p></th>
                            <th><p style="padding: 0; margin: 0;">Satisfied</p><p style="font-size: x-small;padding: 0; margin: 0;">(Nasiyahan)</p></th>
                            <th><p style="padding: 0; margin: 0;">Very Satisfied</p><p style="font-size: x-small;padding: 0; margin: 0;">(Lubhang Nasiyahan)</p></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><p style="font-weight: bold; text-align: left;padding: 0; margin: 0;">Responsiveness (Pagtugon)</p><p style="font-size: x-small;text-align: left;padding: 0; margin: 0;">Willingness to help, assist, and provide promt service (Handang tumugon at magbigay ng mabilis na serbisyo)</p></td>
                            <td><input type="checkbox" name="responsiveness_rating" value="Very Dissatisfied"></td>
                            <td><input type="checkbox" name="responsiveness_rating" value="Dissatisfied"></td>
                            <td><input type="checkbox" name="responsiveness_rating" value="Satisfied"></td>
                            <td><input type="checkbox" name="responsiveness_rating" value="Very Satisfied"></td>
                        </tr>
                        <tr>
                            <td><p style="font-weight: bold; text-align: left;padding: 0; margin: 0;">Timeliness (Bilis ng Pagtugon)</p><p style="font-size: x-small;text-align: left;padding: 0; margin: 0;">Satisfaction with the timeliness of service/response to your needs (Kontento sa bilis ng serbisyo/pagtugon sa iyong pangangailangan)</p></td>
                            <td><input type="checkbox" name="timeliness_rating" value="Very Dissatisfied"></td>
                            <td><input type="checkbox" name="timeliness_rating" value="Dissatisfied"></td>
                            <td><input type="checkbox" name="timeliness_rating" value="Satisfied"></td>
                            <td><input type="checkbox" name="timeliness_rating" value="Very Satisfied"></td>
                        </tr>
                        <tr>
                            <td><p style="font-weight: bold;text-align: left; padding: 0; margin: 0;">Communication (Pakikipag-usap)</p><p style="font-size: x-small;text-align: left;padding: 0; margin: 0;">Act of keeping citizens informed in a language they can easily understand and delivered courteously (Paggamit ng wika na madaling maunawan at naipapahayag nang magalang)</p></td>
                            <td><input type="checkbox" name="communication_rating" value="Dissatisfied"></td>
                            <td><input type="checkbox" name="communication_rating" value="Satisfied"></td>
                            <td><input type="checkbox" name="communication_rating" value="Very Dissatisfied"></td>
                            <td><input type="checkbox" name="communication_rating" value="Very Satisfied"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <br>

            <div class="form-group">
                <label for="suggestions">Additional comments or suggestions (Karagdagang komento o suhestiyon):</label>
                <textarea id="suggestions" name="suggestions" rows="5">{{ old(key: 'suggestions') }}</textarea>
            </div>

            <button type="submit" class="btn-submit">Submit</button>
        </form>
    </div>

    <script>
        // JavaScript to handle the visual selection of staffs
        document.addEventListener('DOMContentLoaded', () => {
            const staffItems = document.querySelectorAll('.staff-item');
            const ratingTables = document.querySelectorAll('.rating-table');
            const successMessage = document.getElementById('success-message');

            staffItems.forEach(item => {
                item.addEventListener('click', () => {
                    staffItems.forEach(i => i.classList.remove('selected'));
                    item.classList.add('selected');
                });
            });

            ratingTables.forEach(table => {
                const checkboxes = table.querySelectorAll('input[type="checkbox"]');
                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        if (this.checked) {
                            // Get all checkboxes with the same name as the one that was just checked
                            const groupName = this.name;
                            const groupCheckboxes = table.querySelectorAll(`input[name="${groupName}"]`);

                            // Uncheck all checkboxes in the group except the current one
                            groupCheckboxes.forEach(cb => {
                                if (cb !== this) {
                                    cb.checked = false;
                                }
                            });
                        }
                    });
                });
            });

            // Check if the element exists
            if (successMessage) {
                // Set a timeout to hide the element after 5000 milliseconds (5 seconds)
                setTimeout(() => {
                    successMessage.style.display = 'none';
                }, 5000); // You can change this value to your preferred timeout in milliseconds
            }
        });
    </script>
</body>
</html>
