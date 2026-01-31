# Admin & User Management Guide

## Login Credentials

**Default Admin Login:**
- Email: `admin@demo.com`
- Password: `Admin@12345`

⚠️ **IMPORTANT:** Change this password immediately after first login!

## Admin Dashboard

The admin dashboard provides complete control over all website content:

### 📋 Statistics Overview
- Real-time counts of Services, Clients, Blog Posts, Messages, and Users
- Visual indicators with color-coded cards
- Hover effects for better UX

### Content Management

#### 1. **Services Management** (📋)
- Add, edit, delete services
- Set sort order for display
- Publish/draft status control
- Full HTML editor for content
- SEO title and description fields

**To add a service:**
1. Go to Admin → Services
2. Click "Add New"
3. Enter title, slug (URL-friendly name), excerpt
4. Add detailed HTML content
5. Set SEO metadata
6. Click Publish

#### 2. **Clients Management** (🏢)
- Add happy client companies
- Manage client logos/images
- Sort order control
- Publish/draft status

**To add a client:**
1. Go to Admin → Clients
2. Click "Add New"
3. Enter client name
4. Click Publish

#### 3. **Blog Posts** (📰)
- Full blog management system
- Title, slug, excerpt, content
- Publish date scheduling
- SEO optimization fields
- Draft/published status

**To write a blog post:**
1. Go to Admin → Blog Posts
2. Click "Add New"
3. Write post content
4. Set publish date
5. Click Publish

#### 4. **Site Settings** (⚙️)
- Update business name
- Modify tagline/description
- Change phone number
- Update email address
- Add business address
- Configure WhatsApp number
- Add social media links (Facebook, LinkedIn)
- Add owner information (name, title, bio, etc.)

#### 5. **Contact Messages** (💬)
- View all contact form submissions
- See sender details (name, email, phone)
- Read complete messages
- Export or delete messages
- Track submission date/time

#### 6. **User Management** (👥)
- Create new admin users
- Reset passwords
- Delete users
- Manage user permissions

**To add a new admin user:**
1. Go to Admin → Users
2. Click "Add New"
3. Enter email address
4. Set secure password
5. Click Create

### Quick Actions Panel

Right sidebar provides shortcuts for:
- Adding new services
- Adding new clients
- Writing blog posts
- Editing site settings
- Managing users
- Logout

### Recent Messages Widget

Displays the 5 most recent contact form submissions with:
- Sender name
- Email address
- Message subject
- Submission date
- Quick link to view all

## Admin Features

### Full CRUD Operations
✅ Create — Add new content  
✅ Read — View all content  
✅ Update — Edit existing content  
✅ Delete — Remove content  

### Access Control
- Admin-only authentication
- Session-based security
- CSRF protection on all forms
- Rate limiting on login attempts
- Secure password hashing

### Content Publishing
- Draft/Published status system
- Control which content appears on website
- Schedule blog posts
- Manage visibility

### SEO Management
- Custom titles and descriptions
- URL slug control
- Meta tag optimization
- Blog post SEO fields

## Security Features

1. **Authentication**
   - Email/password login required
   - Encrypted password storage (bcrypt)
   - Session management

2. **Protection**
   - CSRF token validation
   - SQL injection prevention
   - XSS protection
   - Rate limiting (20 login attempts per 10 minutes)

3. **Best Practices**
   - Change default password immediately
   - Use strong passwords (8+ chars, mix of types)
   - Keep software updated
   - Regular backups

## Database Structure

**Users Table:**
- ID, Email, Password Hash, Created Date

**Services Table:**
- ID, Title, Slug, Excerpt, Content, SEO Fields, Status, Sort Order, Dates

**Clients Table:**
- ID, Name, Status, Sort Order, Dates

**Posts Table:**
- ID, Title, Slug, Excerpt, Content, SEO Fields, Status, Publish Date, Dates

**Contacts Table:**
- ID, Name, Email, Phone, Subject, Message, IP, Created Date

**Settings Table:**
- ID, Site Name, Tagline, Phone, Email, Address, WhatsApp, Social Links, Owner Info, Updated Date

## Workflow Example

### Publishing a New Service

1. **Login** → admin@demo.com / password
2. **Navigate** → Dashboard → Services
3. **Create**:
   - Title: "Income Tax Filing"
   - Slug: "income-tax-filing"
   - Excerpt: "Complete income tax filing and compliance support"
   - Content: Add detailed HTML content
   - SEO Title: "Professional Income Tax Filing Services"
   - SEO Description: "Expert income tax filing assistance..."
4. **Publish** → Click "Publish" button
5. **Verify** → Visit homepage to see new service in "Our Services" section

### Adding a Happy Client

1. **Navigate** → Dashboard → Clients
2. **Add New** → Enter company name "Acme Corporation"
3. **Publish** → Click "Publish"
4. **Image** → Upload `assets/client-acme-corporation.jpg`
5. **Verify** → Check "Happy Clients" section on homepage

### Responding to Contact Messages

1. **View** → Dashboard shows recent messages
2. **Click** → "View" to see full message details
3. **Respond** → Use email address to reply
4. **Archive** → Delete when handled

## Tips

- **Sort Order** — Use numbers (1, 2, 3...) to control display order
- **Slugs** — Use lowercase, hyphens only (e.g., "my-service")
- **Images** — Add to `assets/service-*.jpg` and `assets/client-*.jpg`
- **Content** — Use simple HTML or paste from WordPress
- **Testing** — Draft before publishing to review

## Support

For issues or questions:
1. Check database connection in `config.php`
2. Verify file permissions in `/admin` folder
3. Check browser console for JavaScript errors
4. Clear browser cache and refresh

---

**Last Updated:** January 28, 2026  
**Version:** 1.0  
**Status:** Ready for Production
