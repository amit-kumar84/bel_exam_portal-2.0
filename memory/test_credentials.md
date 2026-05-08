# Test Credentials — BEL Kotdwar Examination Portal

> Default seeded credentials.  These come from `includes/config.php`
> (Super Admin) and `sample_data.sql` (demo admins + students).
> **Rotate the Super Admin password before deploying to production.**

## Super Admin
| Field    | Value                  |
| -------- | ---------------------- |
| URL      | `/admin/login.php`     |
| Email    | `admin@belkotdwar.in`  |
| Password | `Admin@123`            |

## Demo Admins (only present after `sample_data.sql` import)
| Email                          | Password    |
| ------------------------------ | ----------- |
| `rajesh.sharma@belkotdwar.in`  | `Admin@123` |
| `priya.verma@belkotdwar.in`    | `Admin@123` |

## Demo Students (only present after `sample_data.sql` import)
| Roll / Staff ID | DOB         | Password |
| --------------- | ----------- | -------- |
| `BEL-KOT-001`   | `1998-03-15`| `stud01` |
| `BEL-KOT-002`   | `2000-07-22`| `stud01` |
| `BEL-KOT-003`   | `1999-11-09`| `stud01` |
| `BEL-KOT-004`   | `2001-01-18`| `stud01` |
| `BEL-KOT-005`   | `1997-09-30`| `stud01` |

## Database (development)
| Field    | Value             |
| -------- | ----------------- |
| Host     | `127.0.0.1:3306`  |
| Database | `bel_exam_portal` |
| User     | `belapp`          |
| Password | `belapp123`       |

## Application URLs (preview)
- Public landing: `/index.php`
- Admin login:    `/admin/login.php`
- Student login:  `/student/login.php`
