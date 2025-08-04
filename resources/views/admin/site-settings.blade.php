<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Site Settings - Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fc;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .header {
      background: linear-gradient(135deg, #0e76a8, #00b4d8);
      color: white;
      padding: 2rem 1.5rem;
      border-radius: 1rem;
      margin-bottom: 2rem;
      text-align: center;
    }

    .team-member-block {
      position: relative;
      background: #fafafa;
      border: 1px solid #dee2e6;
      padding: 1rem 1rem 1rem 140px;
      border-radius: 1rem;
      display: flex;
      gap: 1rem;
      min-height: 140px;
    }

    .team-member-block img {
      position: absolute;
      top: 1rem;
      left: 1rem;
      width: 110px;
      height: 110px;
      object-fit: cover;
      border-radius: 0.75rem;
      border: 2px solid #00b4d8;
    }

    .remove-member {
      position: absolute;
      top: 0.75rem;
      right: 0.75rem;
      background-color: #dc3545;
      color: white;
      border: none;
      border-radius: 0.75rem;
      padding: 0.3rem 0.75rem;
      cursor: pointer;
      font-weight: bold;
    }

    .scroll-box {
      max-height: 450px;
      overflow-y: auto;
    }

    .btn-submit {
      padding: 0.75rem 3rem;
      font-size: 1.2rem;
      border-radius: 2rem;
    }

    .section-header {
      font-size: 1.5rem;
      font-weight: 600;
      color: #0e76a8;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 0.5rem;
    }

    .section-header hr {
      flex-grow: 1;
      border-top: 2px solid #0e76a8;
      margin-left: 1rem;
    }

    .site-settings-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 1rem 1.5rem;
    }

    @media (min-width: 1300px) {
      .site-settings-container {
         margin-left: 250px;
        padding: 1rem 5rem;
      }
    }

    @media (min-width: 1025px) and (max-width: 1299px) {
      .site-settings-container {
          margin-left: 173px;
        padding: 1rem 4rem;
      }
    }

    @media (max-width: 991px) {
      .site-settings-container {
        padding: 1rem;
      }
    }

    @media (max-width: 767.98px) {
      .site-settings-container {
        padding: 0.75rem;
      }

      .form-section {
        padding: 1rem;
      }
    }

    label i {
      margin-right: 5px;
      color: #0e76a8;
    }
  </style>
</head>
<body>

@include('admin.admin_navigation')

<div class="site-settings-container container py-4">
  <div class="header">
    <h1 class="fw-bold">Site Settings</h1>
    <p class="mb-0">Update site content including impact stats, team, contact & social media links.</p>
  </div>
    <!-- ✅ Display Error Alert -->
  @if ($errors->any())
    <div class="alert alert-danger text-center" id="error-alert">
      <strong>Please fix the following errors:</strong>
      <ul class="mb-0 mt-2">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if(session('success'))
  <div class="alert alert-success text-center" role="alert" id="success-alert">
    {{ session('success') }}
  </div>
  @endif

  <form id="site-settings-form" action="{{ route('admin.site-settings.update') }}" method="POST" enctype="multipart/form-data" class="mb-5">
    @csrf

    <!-- Impact Stats -->
    <div class="mb-5">
      <div class="section-header">
        <i class="bi bi-bar-chart-line-fill"></i> Impact Stats <hr />
      </div>
      <div class="row g-3">
        <div class="col-md-4">
          <label for="clients_served" class="form-label"><i class="bi bi-people-fill"></i>Clients Served</label>
          <input type="number" class="form-control" id="clients_served" name="impact_stats[clients_served]" value="{{ old('impact_stats.clients_served', $content->impact_stats['clients_served'] ?? '') }}" min="0" />
        </div>
        <div class="col-md-4">
          <label for="years_experience" class="form-label"><i class="bi bi-award-fill"></i>Years of Experience</label>
          <input type="number" class="form-control" id="years_experience" name="impact_stats[years_experience]" value="{{ old('impact_stats.years_experience', $content->impact_stats['years_experience'] ?? '') }}" min="0" />
        </div>
        <div class="col-md-4">
          <label for="satisfaction" class="form-label"><i class="bi bi-emoji-smile-fill"></i>Customer Satisfaction (%)</label>
          <input type="number" class="form-control" id="satisfaction" name="impact_stats[satisfaction]" value="{{ old('impact_stats.satisfaction', $content->impact_stats['satisfaction'] ?? '') }}" min="0" max="100" />
        </div>
      </div>
    </div>

    <!-- Team Members -->
    <div class="mb-5">
      <div class="section-header">
        <i class="bi bi-people-fill"></i> Team Members <hr />
      </div>
      <div class="scroll-box mb-3" id="team-members-container">
        <div class="row g-4" id="team-members-row">
          @php
            $teamMembers = old('team', $content->team ?? []);
            if (empty($teamMembers)) $teamMembers = [['id' => \Str::uuid(), 'name'=>'', 'role'=>'', 'image'=>'']];
          @endphp

          @foreach($teamMembers as $index => $member)
            <div class="col-md-6" data-member-index="{{ $index }}">
              <div class="team-member-block">
                <button type="button" class="remove-member" title="Remove team member" aria-label="Remove team member" onclick="removeTeamMember(this)">×</button>
                @if(!empty($member['image']))
                  <img src="{{ asset('storage/' . $member['image']) }}" alt="Team Member Image" />
                @else
                  <img style="display:none;" alt="Team Member Image" />
                @endif
                <div class="flex-grow-1">
                  <input type="hidden" name="team[{{ $index }}][id]" value="{{ $member['id'] ?? \Str::uuid() }}" />
                  <label for="team_name_{{ $index }}" class="form-label"><i class="bi bi-person-fill"></i>Name</label>
                  <input type="text" class="form-control mb-2" id="team_name_{{ $index }}" name="team[{{ $index }}][name]" value="{{ $member['name'] ?? '' }}" placeholder="Enter full name" />
                  <label for="team_role_{{ $index }}" class="form-label"><i class="bi bi-briefcase-fill"></i>Role</label>
                  <input type="text" class="form-control mb-2" id="team_role_{{ $index }}" name="team[{{ $index }}][role]" value="{{ $member['role'] ?? '' }}" placeholder="Enter role or position" />
                  <label for="team_image_{{ $index }}" class="form-label"><i class="bi bi-image-fill"></i>Image</label>
                  <input type="file" class="form-control" id="team_image_{{ $index }}" name="team[{{ $index }}][image]" accept="image/*" onchange="previewImage(this)" />
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
      <button type="button" id="add-member-btn" class="btn btn-outline-primary fw-semibold">+ Add Team Member</button>
    </div>

    <!-- Contact Information -->
    <div class="mb-5">
      <div class="section-header">
        <i class="bi bi-telephone-fill"></i> Contact Information <hr />
      </div>
      <div class="mb-3">
        <label for="contact_address" class="form-label"><i class="bi bi-geo-alt-fill"></i>Address</label>
        <input type="text" class="form-control" id="contact_address" name="contact[address]" value="{{ old('contact.address', $content->contact['address'] ?? '') }}" placeholder="Enter contact address" />
      </div>
      <div class="mb-3">
        <label for="contact_phone" class="form-label"><i class="bi bi-telephone-fill"></i>Phone</label>
        <input type="text" class="form-control" id="contact_phone" name="contact[phone]" value="{{ old('contact.phone', $content->contact['phone'] ?? '') }}" placeholder="Enter phone number" />
      </div>
      <div class="mb-3">
        <label for="contact_email" class="form-label"><i class="bi bi-envelope-fill"></i>Email</label>
        <input type="email" class="form-control" id="contact_email" name="contact[email]" value="{{ old('contact.email', $content->contact['email'] ?? '') }}" placeholder="Enter email address" />
      </div>
    </div>

    <!-- Social Media Links -->
    <div class="mb-5">
      <div class="section-header">
        <i class="bi bi-share-fill"></i> Social Media Links <hr />
      </div>
      <div class="mb-3">
        <label for="social_facebook" class="form-label"><i class="bi bi-facebook"></i>Facebook URL</label>
        <input type="url" class="form-control" id="social_facebook" name="social_links[facebook]" value="{{ old('social_links.facebook', $content->social_links['facebook'] ?? '') }}" placeholder="https://facebook.com/yourpage" />
      </div>
      <div class="mb-3">
        <label for="social_instagram" class="form-label"><i class="bi bi-instagram"></i>Instagram URL</label>
        <input type="url" class="form-control" id="social_instagram" name="social_links[instagram]" value="{{ old('social_links.instagram', $content->social_links['instagram'] ?? '') }}" placeholder="https://instagram.com/yourprofile" />
      </div>
      <div class="mb-3">
        <label for="social_viber" class="form-label"><i class="bi bi-chat-fill"></i>Whatapps Contact</label>
        <input type="text" class="form-control" id="social_viber" name="social_links[viber]" value="{{ old('social_links.viber', $content->social_links['viber'] ?? '') }}" placeholder="Enter Whatapps number or link" />
      </div>
    </div>

    <button type="submit" class="btn btn-primary btn-submit">Save Changes</button>
  </form>
</div>

<script>
  let teamIndex = {{ count($teamMembers) ?? 1 }};

  // Remove team member block
  function removeTeamMember(btn) {
    const container = document.getElementById('team-members-row');
    const memberDiv = btn.closest('[data-member-index]');
    if (memberDiv) {
      memberDiv.remove();
      reindexTeamMembers();
    }
  }

  // Reindex team member input names after remove
  function reindexTeamMembers() {
    const members = document.querySelectorAll('#team-members-row > div');
    members.forEach((div, idx) => {
      div.setAttribute('data-member-index', idx);
      div.querySelectorAll('input, label').forEach(el => {
        if (el.tagName === 'LABEL') {
          // Update for attribute
          const forAttr = el.getAttribute('for');
          if (forAttr) {
            const newFor = forAttr.replace(/\d+/, idx);
            el.setAttribute('for', newFor);
          }
        } else if (el.tagName === 'INPUT') {
          // Update name attribute
          if (el.name) {
            el.name = el.name.replace(/\[\d+\]/, `[${idx}]`);
          }
          // Update id attribute
          if (el.id) {
            el.id = el.id.replace(/\d+/, idx);
          }
        }
      });
    });
    teamIndex = members.length;
  }

  // Preview image on file select
  function previewImage(input) {
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const img = input.closest('.team-member-block').querySelector('img');
        img.src = e.target.result;
        img.style.display = 'block';
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  // Add new team member block
  document.getElementById('add-member-btn').addEventListener('click', () => {
    const container = document.getElementById('team-members-row');

    const newDiv = document.createElement('div');
    newDiv.classList.add('col-md-6');
    newDiv.setAttribute('data-member-index', teamIndex);

    newDiv.innerHTML = `
      <div class="team-member-block">
        <button type="button" class="remove-member" title="Remove team member" aria-label="Remove team member" onclick="removeTeamMember(this)">×</button>
        <img style="display:none;" alt="Team Member Image" />
        <div class="flex-grow-1">
          <input type="hidden" name="team[${teamIndex}][id]" value="${crypto.randomUUID()}" />
          <label for="team_name_${teamIndex}" class="form-label"><i class="bi bi-person-fill"></i>Name</label>
          <input type="text" class="form-control mb-2" id="team_name_${teamIndex}" name="team[${teamIndex}][name]" placeholder="Enter full name" />
          <label for="team_role_${teamIndex}" class="form-label"><i class="bi bi-briefcase-fill"></i>Role</label>
          <input type="text" class="form-control mb-2" id="team_role_${teamIndex}" name="team[${teamIndex}][role]" placeholder="Enter role or position" />
          <label for="team_image_${teamIndex}" class="form-label"><i class="bi bi-image-fill"></i>Image</label>
          <input type="file" class="form-control" id="team_image_${teamIndex}" name="team[${teamIndex}][image]" accept="image/*" onchange="previewImage(this)" />
        </div>
      </div>
    `;

    container.appendChild(newDiv);
    teamIndex++;
  });

 // Auto-dismiss alerts
  window.onload = () => {
    const success = document.getElementById('success-alert');
    const error = document.getElementById('error-alert');
    if (success) setTimeout(() => success.style.display = 'none', 5000);
    if (error) setTimeout(() => error.style.display = 'none', 6000);
  };
</script>

</body>
</html>
