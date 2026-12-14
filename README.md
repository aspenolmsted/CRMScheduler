# CRMScheduler — Event Resource & Volunteer Scheduling for SuiteCRM

**Author:** Aspen Olmsted ([alliance.biz](https://alliance.biz))  
**Compatibility:** SuiteCRM 7.x / 8.x (SugarCRM 6.5 – 8.x CE)  

## Overview

**CRMScheduler** is a resource, timeline, and volunteer shift scheduling suite for SuiteCRM. It extends SuiteCRM's core `FP_events` and `Contacts` modules with three custom modules—**Resources** (`crmsched_Resources`), **Schedule Blocks** (`crmsched_ScheduleBlocks`), and **Resource Allocations** (`crmsched_ResourceAllocations`)—to manage physical spaces, AV/production equipment, vehicles, staff roles, and volunteer shifts across event phases. Resources can also be **people** such as **Ushers** or **Tour Guides**, who are scheduled onto event phases and can review, **confirm**, and **add notes to** their requests from a companion Joomla component.

In addition to the three core modules, version 1.1.0 adds **Schedule Templates** (`crmsched_ScheduleTemplates`, `crmsched_TemplateBlocks`, `crmsched_TemplateAllocations`) and a Joomla component (`joomla/com_crmscheduler`).

---

## Core Modules & Data Model

### 1. Resources (`crmsched_Resources`)
Catalogs every bookable asset, space, staff role, or volunteer available for scheduling:
* **Resource Types (`resource_type`):** Room / Space (`space`), AV / Equipment (`equipment`), Staff / Role (`staff`), Volunteer (`volunteer`), and Vehicle (`vehicle`).
* **Quantity Available vs. Capacity:**
  * **`quantity_available`:** The number of interchangeable bookable units in inventory (e.g., `1` for a single hall, `6` for wireless microphones, or `6` for an open volunteer shift pool). Used by conflict detection to prevent over-booking.
  * **`capacity`:** Maximum occupancy, seating, or load rating of a single unit (e.g., `450` attendees for a main hall). Informational for venue/event planning.
* **Turnaround Buffers:** `setup_buffer_minutes` and `teardown_buffer_minutes` reserve prep and strike time around allocations.
* **Volunteer & Contact Attributes:** Optional `contact_id` link to `Contacts` for named individual volunteers, `skills_certifications` for qualifications, and `min_shift_minutes` for minimum shift duration rules.

### 2. Schedule Blocks (`crmsched_ScheduleBlocks`)
Breaks an `FP_events` record into discrete, timed operational phases:
* **Phases (`phase_type`):** Load-In (`load_in`), Rehearsal (`rehearsal`), Event / Show (`event`), and Load-Out / Strike (`load_out`).
* **Time Windows:** `start_datetime` and `end_datetime` (`datetimecombo` / `datetime`) define the block's scheduled start and end.
* **Status (`block_status`):** `tentative`, `confirmed`, or `cancelled`.
* **Event Subpanel:** Appears directly under each `FP_events` record via the `fp_events_crmsched_scheduleblocks` relationship.

### 3. Resource Allocations (`crmsched_ResourceAllocations`)
Assigns a resource or volunteer to a schedule block for either the full block duration or a specific sub-window:
* **Allocation Window:** `allocated_start` and `allocated_end` (`datetimecombo` / `datetime`) allow partial-block bookings and staggered crew/equipment handoffs without creating extra schedule blocks.
* **Quantity & Status:** `quantity_allocated` tracks how many units of the resource are committed; `allocation_status` tracks lifecycle state (`requested`, `hold`, `confirmed`, `released`, `cancelled`).
* **Subpanels:** Displayed under both `crmsched_ScheduleBlocks` and `crmsched_Resources` (`metadata/subpanels/default.php`).
* **Allocation Defaults:** Creating an allocation from a schedule block's subpanel preselects that block and its time window. **Allocation Summary** is optional; if left blank on save, it defaults to `Schedule Block - Resource (Start - End)`.

---

## Volunteer Scheduling & Contacts Integration

CRMScheduler supports both **named individual volunteers** (`resource_type = 'volunteer'`, `quantity_available = 1`, linked to `Contacts` via `contact_id`) and **pooled volunteer shifts** (`quantity_available > 1` with individual people assigned per shift):

* **Shift Roles (`shift_role`):** Categorizes volunteer and staff assignments (`greeter`, `check_in`, `usher`, `box_office`, `backstage`, `av_assist`, `floater`).
* **Shift Contact Link (`shift_contact_id`):** Links each shift allocation directly to a `Contacts` record (`contacts_crmsched_resourceallocations`) so every volunteer's Contact DetailView displays a **Volunteer Shifts** subpanel of past and upcoming assignments.
* **Attendance & Hours Tracking:** Records actual arrival (`checked_in_at`), departure (`checked_out_at`), and `hours_credited` (`decimal(6,2)`) on each allocation for volunteer hours reporting. When both check-in and check-out times are set, `hours_credited` is automatically calculated unless manually overridden.
* **Volunteer Conflict & Shift Rules:** Prevents double-booking a volunteer `Contact` across overlapping allocations (even inside pooled resources), enforces `min_shift_minutes`, and applies resource `setup_buffer_minutes` / `teardown_buffer_minutes` when auto-filling allocation windows.

---

## Ushers, Tour Guides & Other People Resources

Resources are not limited to rooms and equipment. Create a **Staff / Role** or **Volunteer** resource (for example *Ushers* or *Tour Guides*) and allocate it to schedule blocks. Link the resource (`contact_id`) or each allocation (`shift_contact_id`) to the person's `Contacts` record and/or assign the allocation to a SuiteCRM user (the allocation owner). Use `shift_role` (e.g. `usher`) to describe the duty. Those people can then see and respond to their requests in Joomla (below).

---

## Schedule Templates

A **Schedule Template** is a reusable set of blocks (for example Setup, Performance, Teardown) with **relative minutes** from the event start/end, plus **resource type** requirements per block.

* Template Blocks and Template Resource Requirements default their parent template when created from the template's subpanels.
* On an event's **Schedule Blocks** subpanel, click **Apply Template** to generate real schedule blocks and allocations. Blocks that were already applied or that would end before they start are skipped and reported in the result message.
* Select **Copy per day** to create each template block for every calendar date from the event start through end, inclusive, in the applying user's timezone. Each day's start and end anchors use the event's respective local clock times; offsets still apply in minutes. The local date is appended to the block name, and a repeat application skips previously created copies for that template block and date. Blocks whose computed end is not after their start are skipped, so overnight blocks need suitable offsets. A nonexistent daylight-saving anchor is also skipped and reported.
* With CRMEvent installed, the **Events** subpanel of a Program also offers **Apply Template**, with the same per-day option. It applies the chosen template to each event in the program that the user can edit; inaccessible or invalid events are reported as skipped. Standard (non-daily) application skips a template block if any copy already exists for that event; daily application tracks each date separately.
* After installing or upgrading CRMScheduler, run **Quick Repair and Rebuild** and execute any resulting database changes to add the daily-copy tracking field.
* Schedule blocks and allocations auto-fill their start/end from the selected event / schedule block.

---

## Joomla Component: My Resource Assignments (`com_crmscheduler`)

The `joomla/com_crmscheduler` folder is a Joomla 4/5 component for resources such as **Ushers and Tour Guides**. A logged-in Joomla user sees every resource allocation attached directly to a **Contact with their email address**, allocated to a resource linked to that Contact, or **owned by a SuiteCRM user with their email address**, including event, block, resource, role, start/end (shown in the user's timezone), quantity, and status.

* **Confirm & Decline:** when an allocation is in the *Requested* status, the user can press **Confirm** (`confirmed`). Active *Requested* or *Confirmed* upcoming assignments can also be **Declined** (`released`). Conflict checks still run on save.
* **Open Volunteer Shifts:** unassigned *Requested* `volunteer` shifts can be browsed and **Claimed** directly from the portal (splitting 1 unit off a pooled shift and enforcing volunteer conflict checks).
* **Notes:** whatever the status, the user can add or edit a **note** on the assignment. It is stored in the allocation's `volunteer_notes` field (label *Assignee Notes*) for coordinators to read in SuiteCRM.
* **Settings (component Options):** SuiteCRM URL, API user/password, optional HMAC `api_secret` (matching `$sugar_config['crmscheduler_api_secret']`), configurable **Requested / Confirmed / Declined** status values, and toggles for **Show Released / Cancelled**, **Show Past Assignments**, and **Show Open Volunteer Shifts**.

**Setup**
1. Install the SuiteCRM package (it registers the `crmsched_myassignments` entry point), then run **Quick Repair and Rebuild** and execute the generated SQL.
2. Zip the contents of `joomla/com_crmscheduler` and install it in Joomla.
3. In the component Options, enter the SuiteCRM URL and API credentials.
4. Add a menu item **My Resource Assignments**, or link to `index.php?option=com_crmscheduler&view=assignments`.

The component fetches everything in one request to `index.php?entryPoint=crmsched_myassignments`, authenticated with the configured API user.

---

## Installation & Post-Install Setup

1. **Upload via Module Loader:**
   * Navigate to **Admin → Module Loader**, upload the `CRMScheduler` package zip, and click **Install**.
2. **Review the CRMScheduler menu filter:**
   * CRMScheduler's Resources, Schedule Blocks, Resource Allocations, and Schedule Templates tabs are grouped under the **CRMScheduler** menu filter. They are removed from existing tab groups to avoid duplicate tabs.
   * If CRMBI is installed, the installer also adds Schedule Blocks, Resource Allocations, and Volunteer Hours reports.
3. **Verify Module & Subpanel Display:**
   * Open **Admin → Display Modules and Subpanels** and confirm **Resources**, **Schedule Blocks**, **Resource Allocations**, and **Schedule Templates** are listed under **Displayed Modules**.
4. **Run Quick Repair and Rebuild:**
   * Navigate to **Admin → Repair → Quick Repair and Rebuild**.
   * Scroll to the bottom of the results page and click **Execute** on any generated `CREATE TABLE` / `ALTER TABLE` SQL statements to ensure all `datetime` columns and relationship tables are created.
5. **Configure Role Permissions (Optional):**
   * In **Admin → Role Management**, grant **List**, **View**, **Edit**, and **Delete** permissions on `crmsched_Resources`, `crmsched_ScheduleBlocks`, and `crmsched_ResourceAllocations` for event coordinators and volunteer leads.

---

## Repository Structure

```text
CRMScheduler/
├── manifest.php                                                # SuiteCRM Module Loader manifest
├── README.md
├── joomla/
│   └── com_crmscheduler/                                       # Joomla component: My Resource Assignments (confirm & notes)
├── modules/
│   ├── crmsched_Resources/                                     # Spaces, equipment, staff, volunteers & vehicles
│   │   ├── crmsched_Resources.php
│   │   ├── Menu.php
│   │   ├── vardefs.php
│   │   ├── language/en_us.lang.php
│   │   └── metadata/
│   │       ├── detailviewdefs.php
│   │       ├── editviewdefs.php
│   │       ├── listviewdefs.php
│   │       ├── searchdefs.php
│   │       ├── subpaneldefs.php
│   │       └── subpanels/default.php
│   ├── crmsched_ScheduleBlocks/                                # Timed event phases (Load-In, Rehearsal, Show, Load-Out)
│   │   ├── crmsched_ScheduleBlocks.php
│   │   ├── Menu.php
│   │   ├── vardefs.php
│   │   ├── language/en_us.lang.php
│   │   └── metadata/
│   │       ├── detailviewdefs.php
│   │       ├── editviewdefs.php
│   │       ├── listviewdefs.php
│   │       ├── searchdefs.php
│   │       ├── subpaneldefs.php
│   │       └── subpanels/default.php
│   ├── crmsched_ScheduleTemplates/                             # Reusable schedule templates (+ TemplateBlocks, TemplateAllocations modules)
│   └── crmsched_ResourceAllocations/                           # Resource & volunteer shift assignments
│       ├── crmsched_ResourceAllocations.php
│       ├── Menu.php
│       ├── vardefs.php
│       ├── language/en_us.lang.php
│       └── metadata/
│           ├── detailviewdefs.php
│           ├── editviewdefs.php
│           ├── listviewdefs.php
│           ├── searchdefs.php
│           └── subpanels/default.php
└── custom/
    ├── metadata/
    │   ├── contacts_crmsched_resourceallocationsMetaData.php   # Contacts 1:N ResourceAllocations relationship
    │   ├── contacts_crmsched_resourcesMetaData.php             # Contacts 1:N Resources relationship
    │   └── fp_events_crmsched_scheduleblocksMetaData.php       # FP_events 1:N ScheduleBlocks relationship
    └── Extension/
        ├── application/
        │   └── Ext/
        │       └── Language/
        │           └── en_us.CRMScheduler_app.php              # Module labels, subpanel titles & dropdown lists
        └── modules/
            ├── Contacts/
            │   └── Ext/
            │       ├── Layoutdefs/
            │       │   └── CRMScheduler_shifts_subpanel.php    # Volunteer Shifts subpanel on Contacts
            │       └── Vardefs/
            │           └── CRMScheduler_volunteers.php         # Contact links to Resources & Allocations
            └── FP_events/
                └── Ext/
                    ├── Language/
                    │   └── en_us.CRMScheduler.php              # Schedule Blocks subpanel label on FP_events
                    └── Layoutdefs/
                        └── CRMScheduler_scheduleblocks_subpanel.php
```