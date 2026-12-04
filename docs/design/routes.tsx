import { createBrowserRouter, Link, NavLink, Outlet, useNavigate, useParams } from "react-router";
import {
  ArrowRight,
  BarChart3,
  BookOpen,
  Building2,
  Check,
  CheckCircle2,
  ChevronDown,
  Clock3,
  Download,
  FileCheck2,
  FileText,
  Filter,
  GraduationCap,
  HandHeart,
  Handshake,
  LayoutDashboard,
  MapPin,
  Menu,
  MessageCircle,
  MoreHorizontal,
  Pencil,
  Plus,
  Search,
  ShieldCheck,
  Sparkles,
  Target,
  TrendingUp,
  Upload,
  UserCheck,
  Users,
  X,
  XCircle,
} from "lucide-react";
import { createContext, FormEvent, ReactNode, useContext, useMemo, useState } from "react";

type Role = "guest" | "student" | "ngo" | "admin";
type FlowStatus = "open" | "applied" | "assigned" | "submitted" | "completed";

type AppState = {
  role: Role;
  setRole: (role: Role) => void;
  flowStatus: FlowStatus;
  setFlowStatus: (status: FlowStatus) => void;
};

const AppContext = createContext<AppState | null>(null);

function useApp() {
  const value = useContext(AppContext);
  if (!value) throw new Error("App context is unavailable");
  return value;
}

const tasks = [
  {
    id: "fundraising-poster",
    title: "Design a fundraising poster",
    ngo: "Kasoa Girls Empowerment Initiative",
    location: "Kasoa, Central Region",
    hours: 4,
    skills: ["Graphic design", "Canva"],
    status: "Open",
    description:
      "Help us create a clear, energetic A4 poster for our school-supplies fundraiser. We will share our logo, campaign details and photos. The final design should work for print and social media.",
  },
  {
    id: "donor-spreadsheet",
    title: "Clean up our donor spreadsheet",
    ngo: "Tamale Youth Literacy Project",
    location: "Remote",
    hours: 3,
    skills: ["Spreadsheets", "Data entry"],
    status: "Open",
    description:
      "Organise and de-duplicate a small donor contact sheet, standardise phone numbers and add simple filters.",
  },
  {
    id: "impact-report",
    title: "Write a one-page impact report",
    ngo: "Cape Coast Community Pantry",
    location: "Remote",
    hours: 6,
    skills: ["Writing", "Research"],
    status: "Assigned",
    description:
      "Turn our programme notes and activity numbers into a concise, donor-friendly one-page impact summary.",
  },
  {
    id: "website-audit",
    title: "Audit our website accessibility",
    ngo: "Accra Ability Network",
    location: "Accra / Remote",
    hours: 8,
    skills: ["Web development", "Accessibility"],
    status: "Open",
    description:
      "Review five key pages and share practical accessibility improvements our volunteer developer can implement.",
  },
  {
    id: "social-calendar",
    title: "Plan a two-week social media calendar",
    ngo: "Volta Green Schools",
    location: "Remote",
    hours: 5,
    skills: ["Social media", "Writing"],
    status: "Completed",
    description:
      "Create a practical two-week content plan to help us share school garden stories and volunteer opportunities.",
  },
];

function AppRoot() {
  const [role, setRole] = useState<Role>("guest");
  const [flowStatus, setFlowStatus] = useState<FlowStatus>("open");
  return (
    <AppContext.Provider value={{ role, setRole, flowStatus, setFlowStatus }}>
      <Outlet />
    </AppContext.Provider>
  );
}

export const router = createBrowserRouter([
  {
    Component: AppRoot,
    children: [
      {
        Component: Shell,
        children: [
          { index: true, Component: Home },
          { path: "register", Component: Register },
          { path: "login", Component: Login },
          { path: "pending", Component: PendingApproval },
          { path: "tasks", Component: TaskList },
          { path: "tasks/:taskId", Component: TaskDetail },
          { path: "tasks/:taskId/apply", Component: Apply },
          { path: "tasks/:taskId/applicants", Component: Applicants },
          { path: "tasks/:taskId/upload", Component: Deliverable },
          { path: "post-task", Component: PostTask },
          { path: "my-applications", Component: StudentDashboard },
          { path: "records", Component: Records },
          { path: "ngo-dashboard", Component: NgoDashboard },
          { path: "profile", Component: Profile },
          { path: "admin", Component: AdminApprovals },
          { path: "users", Component: UsersPage },
          { path: "impact", Component: Impact },
          { path: "about", Component: About },
        ],
      },
      { path: "records/:recordId/print", Component: VolunteerRecord },
    ],
  },
]);

function Logo({ light = false }: { light?: boolean }) {
  return (
    <Link to="/" className={`logo ${light ? "logo-light" : ""}`} aria-label="BridgeUp home">
      <span className="logo-mark" aria-hidden="true">
        <span className="bridge-line" />
        <Handshake size={20} strokeWidth={2.4} />
      </span>
      <span>
        Bridge<span>Up</span>
      </span>
    </Link>
  );
}

const navByRole: Record<Role, { label: string; to: string }[]> = {
  guest: [
    { label: "Home", to: "/" },
    { label: "Browse tasks", to: "/tasks" },
    { label: "About", to: "/about" },
  ],
  student: [
    { label: "Tasks", to: "/tasks" },
    { label: "My applications", to: "/my-applications" },
    { label: "My records", to: "/records" },
    { label: "Profile", to: "/profile" },
  ],
  ngo: [
    { label: "Tasks", to: "/tasks" },
    { label: "Post a task", to: "/post-task" },
    { label: "My dashboard", to: "/ngo-dashboard" },
    { label: "Profile", to: "/profile" },
  ],
  admin: [
    { label: "Admin", to: "/admin" },
    { label: "Impact", to: "/impact" },
    { label: "Users", to: "/users" },
  ],
};

function Shell() {
  const { role, setRole } = useApp();
  const [menuOpen, setMenuOpen] = useState(false);
  return (
    <div className="app-shell">
      <header className="site-header">
        <div className="nav-wrap">
          <Logo light />
          <nav className={`main-nav ${menuOpen ? "open" : ""}`} aria-label="Main navigation">
            {navByRole[role].map((item) => (
              <NavLink
                key={item.to}
                to={item.to}
                onClick={() => setMenuOpen(false)}
                className={({ isActive }) => (isActive ? "active" : "")}
              >
                {item.label}
              </NavLink>
            ))}
            {role === "guest" ? (
              <div className="nav-actions">
                <Link className="btn btn-ghost-light" to="/login">
                  Log in
                </Link>
                <Link className="btn btn-gold btn-sm" to="/register">
                  Register
                </Link>
              </div>
            ) : (
              <button className="nav-logout" onClick={() => setRole("guest")}>
                Log out
              </button>
            )}
            <div className="mobile-role">
              <RoleSwitcher />
            </div>
          </nav>
          <div className="desktop-role">
            <RoleSwitcher />
          </div>
          <button
            className="menu-button"
            onClick={() => setMenuOpen(!menuOpen)}
            aria-label={menuOpen ? "Close menu" : "Open menu"}
            aria-expanded={menuOpen}
          >
            {menuOpen ? <X /> : <Menu />}
          </button>
        </div>
      </header>
      <main>
        <Outlet />
      </main>
      <Footer />
    </div>
  );
}

function RoleSwitcher() {
  const { role, setRole } = useApp();
  return (
    <label className="role-switcher">
      <span className="sr-only">Preview as role</span>
      <select
        value={role}
        onChange={(e) => setRole(e.target.value as Role)}
        aria-label="Preview app as role"
      >
        <option value="guest">Guest view</option>
        <option value="student">Student view</option>
        <option value="ngo">NGO view</option>
        <option value="admin">Admin view</option>
      </select>
      <ChevronDown size={14} aria-hidden="true" />
    </label>
  );
}

function Footer() {
  return (
    <footer className="footer">
      <div className="footer-grid">
        <div>
          <Logo light />
          <p>Where Student Skills Meet Community Needs.</p>
        </div>
        <div>
          <h3>Explore</h3>
          <Link to="/tasks">Browse tasks</Link>
          <Link to="/about">About BridgeUp</Link>
          <Link to="/register">Create an account</Link>
        </div>
        <div>
          <h3>Our purpose</h3>
          <p>Advancing UN SDG 17 through meaningful local partnerships in Ghana.</p>
        </div>
      </div>
      <div className="footer-bottom">© 2025 BridgeUp · University Web Technologies Project</div>
    </footer>
  );
}

function Button({
  children,
  variant = "primary",
  type = "button",
  disabled,
  onClick,
  className = "",
}: {
  children: ReactNode;
  variant?: "primary" | "gold" | "outline" | "danger" | "soft";
  type?: "button" | "submit";
  disabled?: boolean;
  onClick?: () => void;
  className?: string;
}) {
  return (
    <button
      type={type}
      disabled={disabled}
      onClick={onClick}
      className={`btn btn-${variant} ${className}`}
    >
      {children}
    </button>
  );
}

function StatusBadge({ status }: { status: string }) {
  return <span className={`status status-${status.toLowerCase()}`}>{status}</span>;
}

function Field({
  label,
  placeholder,
  type = "text",
  error,
  hint,
  defaultValue,
}: {
  label: string;
  placeholder?: string;
  type?: string;
  error?: string;
  hint?: string;
  defaultValue?: string;
}) {
  const id = label.toLowerCase().replaceAll(" ", "-");
  return (
    <div className="field">
      <label htmlFor={id}>{label}</label>
      <input
        id={id}
        type={type}
        placeholder={placeholder}
        defaultValue={defaultValue}
        className={error ? "invalid" : ""}
      />
      {hint && <small>{hint}</small>}
      {error && (
        <span className="field-error">
          <XCircle size={14} />
          {error}
        </span>
      )}
    </div>
  );
}

function PageHead({
  eyebrow,
  title,
  text,
  actions,
}: {
  eyebrow?: string;
  title: string;
  text?: string;
  actions?: ReactNode;
}) {
  return (
    <div className="page-head">
      <div>
        {eyebrow && <p className="eyebrow">{eyebrow}</p>}
        <h1>{title}</h1>
        {text && <p>{text}</p>}
      </div>
      {actions && <div className="page-actions">{actions}</div>}
    </div>
  );
}

function Home() {
  return (
    <>
      <section className="hero">
        <div className="hero-inner">
          <div className="hero-copy">
            <div className="hero-kicker">
              <Sparkles size={16} /> Small tasks. Real community impact.
            </div>
            <h1>
              Where Student Skills Meet <span>Community Needs.</span>
            </h1>
            <p>
              BridgeUp connects university students with Ghanaian NGOs for practical, skills-based
              volunteer tasks that take just 2–10 hours.
            </p>
            <div className="hero-actions">
              <Link className="btn btn-gold" to="/register?role=student">
                I’m a student <ArrowRight size={18} />
              </Link>
              <Link className="btn btn-outline-light" to="/register?role=ngo">
                I’m an NGO
              </Link>
            </div>
            <div className="hero-trust">
              <div className="avatar-stack">
                <span>KA</span>
                <span>EN</span>
                <span>AM</span>
              </div>
              <p>Students from Ashesi University are ready to help</p>
            </div>
          </div>
          <div
            className="hero-visual"
            aria-label="Students and NGOs connected through BridgeUp"
            role="img"
          >
            <div className="ghana-shape">GH</div>
            <div className="float-card card-student">
              <GraduationCap />
              <span>
                <b>Student skill</b>Creative design
              </span>
            </div>
            <div className="float-card card-ngo">
              <Building2 />
              <span>
                <b>NGO need</b>Fundraising poster
              </span>
            </div>
            <div className="float-card card-match">
              <CheckCircle2 />
              <span>
                <b>Matched!</b>4 hours of impact
              </span>
            </div>
            <div className="bridge-art">
              <span />
              <span />
              <span />
              <span />
            </div>
          </div>
        </div>
      </section>

      <section className="section how">
        <div className="section-heading">
          <p className="eyebrow">How it works</p>
          <h2>A simple bridge from need to impact</h2>
          <p>One task, one student, one useful result — with a verified record at the end.</p>
        </div>
        <div className="steps">
          {[
            [
              <FileText />,
              "01",
              "Post a task",
              "NGOs share a focused task, the skills needed and a clear time estimate.",
            ],
            [
              <HandHeart />,
              "02",
              "Apply and deliver",
              "Students find a good match, apply and upload their finished work.",
            ],
            [
              <FileCheck2 />,
              "03",
              "Get your record",
              "The NGO confirms the work and BridgeUp creates a printable volunteer record.",
            ],
          ].map(([icon, number, title, text]) => (
            <article className="step-card" key={String(title)}>
              <span className="step-icon">{icon}</span>
              <span className="step-number">{number}</span>
              <h3>{title}</h3>
              <p>{text}</p>
            </article>
          ))}
        </div>
      </section>

      <section className="numbers">
        <div>
          <strong>128</strong>
          <span>tasks completed</span>
        </div>
        <div>
          <strong>642</strong>
          <span>hours volunteered</span>
        </div>
        <div>
          <strong>36</strong>
          <span>NGOs joined</span>
        </div>
      </section>

      <section className="section sdg-callout">
        <div className="sdg-number">17</div>
        <div>
          <p className="eyebrow">Partnerships for the Goals</p>
          <h2>Local partnerships create lasting progress.</h2>
          <p>
            BridgeUp advances SDG target 17.17 by connecting student talent with civil-society
            organisations — while supporting quality education, decent work and poverty reduction.
          </p>
          <Link to="/about" className="text-link">
            Explore our SDG impact <ArrowRight size={16} />
          </Link>
        </div>
      </section>
    </>
  );
}

function Register() {
  const navigate = useNavigate();
  const queryRole = new URLSearchParams(window.location.search).get("role");
  const [choice, setChoice] = useState<"student" | "ngo">(queryRole === "ngo" ? "ngo" : "student");
  const [submitted, setSubmitted] = useState(false);
  function submit(e: FormEvent) {
    e.preventDefault();
    if (!submitted) return setSubmitted(true);
    navigate(choice === "ngo" ? "/pending" : "/login");
  }
  return (
    <section className="auth-page">
      <div className="auth-intro">
        <p className="eyebrow">Join BridgeUp</p>
        <h1>Choose how you’ll make an impact.</h1>
        <p>
          Create your free account. Student profiles are active immediately; new NGO accounts are
          reviewed to keep the community trusted.
        </p>
        <div className="auth-benefit">
          <ShieldCheck />
          <span>
            <b>Trusted connections</b>Every NGO is reviewed by a BridgeUp admin.
          </span>
        </div>
      </div>
      <form className="form-card" onSubmit={submit}>
        <div className="role-choice">
          <button
            type="button"
            className={choice === "student" ? "selected" : ""}
            onClick={() => setChoice("student")}
          >
            <GraduationCap />
            <span>
              <b>Student</b>Volunteer your skills
            </span>
            <CheckCircle2 />
          </button>
          <button
            type="button"
            className={choice === "ngo" ? "selected" : ""}
            onClick={() => setChoice("ngo")}
          >
            <Building2 />
            <span>
              <b>NGO</b>Find skilled support
            </span>
            <CheckCircle2 />
          </button>
        </div>
        <div className="form-title">
          <h2>Create your {choice === "student" ? "student" : "NGO"} account</h2>
          <p>Fields marked with * are required.</p>
        </div>
        <div className="form-grid">
          {choice === "student" ? (
            <>
              <Field
                label="Full name *"
                placeholder="e.g. Ama Mensah"
                error={submitted ? "Please enter your full name." : undefined}
              />
              <Field label="Email address *" type="email" placeholder="ama@ashesi.edu.gh" />
              <Field
                label="Password *"
                type="password"
                placeholder="At least 8 characters"
                hint="Use 8+ characters with a number."
              />
              <div className="field">
                <label htmlFor="university">University *</label>
                <select id="university">
                  <option>Ashesi University</option>
                  <option>University of Ghana</option>
                  <option>KNUST</option>
                  <option>University of Cape Coast</option>
                </select>
              </div>
              <SkillChecks />
            </>
          ) : (
            <>
              <Field
                label="Organisation name *"
                placeholder="e.g. Kasoa Girls Empowerment Initiative"
                error={submitted ? "Organisation name is required." : undefined}
              />
              <Field label="Work email *" type="email" placeholder="hello@yourngo.org" />
              <Field label="Password *" type="password" placeholder="At least 8 characters" />
              <Field label="Website" placeholder="https://yourngo.org" />
              <Field label="Location *" placeholder="Town, Region" />
              <div className="field field-full">
                <label htmlFor="description">Short description *</label>
                <textarea
                  id="description"
                  rows={3}
                  placeholder="Tell students about your mission and community."
                />
              </div>
            </>
          )}
        </div>
        {submitted && (
          <Flash type="error">Please review the highlighted fields before continuing.</Flash>
        )}
        <Button type="submit" variant="gold" className="btn-block">
          {submitted ? "Continue" : "Create account"} <ArrowRight size={18} />
        </Button>
        <p className="form-foot">
          Already have an account? <Link to="/login">Log in</Link>
        </p>
      </form>
    </section>
  );
}

function SkillChecks() {
  return (
    <fieldset className="field field-full">
      <legend>Skills *</legend>
      <p className="field-hint">Choose all that apply.</p>
      <div className="check-grid">
        {[
          "Graphic design",
          "Writing",
          "Spreadsheets",
          "Web development",
          "Research",
          "Social media",
        ].map((skill, index) => (
          <label key={skill}>
            <input type="checkbox" defaultChecked={index < 2} /> <span>{skill}</span>
          </label>
        ))}
      </div>
    </fieldset>
  );
}

function Login() {
  const { setRole } = useApp();
  const navigate = useNavigate();
  const [isNgo, setIsNgo] = useState(false);
  function submit(e: FormEvent) {
    e.preventDefault();
    setRole(isNgo ? "ngo" : "student");
    navigate(isNgo ? "/ngo-dashboard" : "/tasks");
  }
  return (
    <section className="center-page">
      <form className="form-card login-card" onSubmit={submit}>
        <span className="round-icon">
          <Handshake />
        </span>
        <h1>Welcome back</h1>
        <p>Log in to continue making a difference.</p>
        <Field label="Email address" type="email" placeholder="you@example.com" />
        <Field label="Password" type="password" placeholder="Enter your password" />
        <label className="simple-check">
          <input type="checkbox" checked={isNgo} onChange={(e) => setIsNgo(e.target.checked)} />{" "}
          Demo as NGO account
        </label>
        <div className="form-row">
          <label className="simple-check">
            <input type="checkbox" /> Remember me
          </label>
          <a href="#forgot">Forgot password?</a>
        </div>
        <Button type="submit" className="btn-block">
          Log in <ArrowRight size={18} />
        </Button>
        <p className="form-foot">
          New to BridgeUp? <Link to="/register">Create an account</Link>
        </p>
      </form>
    </section>
  );
}

function PendingApproval() {
  return (
    <section className="center-page">
      <div className="message-card">
        <span className="round-icon gold">
          <Clock3 />
        </span>
        <p className="eyebrow">Account submitted</p>
        <h1>We’re reviewing your NGO account.</h1>
        <p>
          Thanks for registering Kasoa Girls Empowerment Initiative. An admin will review your
          details, usually within 2 working days.
        </p>
        <Flash type="info">
          We’ll email <b>hello@kgei.org</b> when your account is approved.
        </Flash>
        <Link className="btn btn-outline" to="/">
          Back to home
        </Link>
      </div>
    </section>
  );
}

function TaskList() {
  const [query, setQuery] = useState("");
  const [showFilters, setShowFilters] = useState(false);
  const filtered = tasks.filter((t) =>
    `${t.title} ${t.ngo} ${t.skills.join(" ")}`.toLowerCase().includes(query.toLowerCase()),
  );
  return (
    <section className="page section">
      <PageHead
        eyebrow="Skills-based volunteering"
        title="Find a task that fits your skills"
        text="Make a meaningful contribution in 2–10 hours, from wherever you are."
      />
      <div className="task-toolbar">
        <label className="search-box">
          <Search size={20} />
          <span className="sr-only">Search tasks</span>
          <input
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            placeholder="Search by task, skill or NGO"
          />
        </label>
        <Button variant="outline" onClick={() => setShowFilters(!showFilters)}>
          <Filter size={18} /> Filters
        </Button>
      </div>
      {showFilters && (
        <div className="filter-panel">
          <div className="field">
            <label htmlFor="skill-filter">Skill</label>
            <select id="skill-filter">
              <option>All skills</option>
              <option>Graphic design</option>
              <option>Writing</option>
              <option>Spreadsheets</option>
            </select>
          </div>
          <div className="field">
            <label htmlFor="hours-filter">Hours</label>
            <select id="hours-filter">
              <option>2–10 hours</option>
              <option>2–4 hours</option>
              <option>5–7 hours</option>
              <option>8–10 hours</option>
            </select>
          </div>
          <div className="field">
            <label htmlFor="status-filter">Status</label>
            <select id="status-filter">
              <option>Any status</option>
              <option>Open</option>
              <option>Assigned</option>
              <option>Completed</option>
            </select>
          </div>
          <button className="text-link">Clear all</button>
        </div>
      )}
      <div className="results-meta">
        <b>{filtered.length} opportunities</b>
        <span>Sorted by newest</span>
      </div>
      {filtered.length ? (
        <div className="task-grid">
          {filtered.map((task) => (
            <TaskCard key={task.id} task={task} />
          ))}
        </div>
      ) : (
        <EmptyState
          icon={<Search />}
          title="No tasks found"
          text="Try a different search or clear your filters."
          action="Clear search"
          onAction={() => setQuery("")}
        />
      )}
      <div className="pagination">
        <button aria-label="Previous page" disabled>
          ‹
        </button>
        <button className="current">1</button>
        <button>2</button>
        <button>3</button>
        <button aria-label="Next page">›</button>
      </div>
    </section>
  );
}

function TaskCard({ task }: { task: (typeof tasks)[number] }) {
  return (
    <article className="task-card">
      <div className="task-card-top">
        <div className="ngo-icon">
          <Building2 />
        </div>
        <StatusBadge status={task.status} />
      </div>
      <div>
        <h2>
          <Link to={`/tasks/${task.id}`}>{task.title}</Link>
        </h2>
        <p className="ngo-name">{task.ngo}</p>
      </div>
      <p className="task-desc">{task.description}</p>
      <div className="tag-row">
        {task.skills.map((skill) => (
          <span className="tag" key={skill}>
            {skill}
          </span>
        ))}
      </div>
      <div className="task-card-foot">
        <span>
          <Clock3 size={17} /> {task.hours} hours
        </span>
        <span>
          <MapPin size={17} /> {task.location}
        </span>
        <Link aria-label={`View ${task.title}`} to={`/tasks/${task.id}`}>
          <ArrowRight />
        </Link>
      </div>
    </article>
  );
}

function TaskDetail() {
  const { taskId } = useParams();
  const { role, flowStatus, setFlowStatus, setRole } = useApp();
  const navigate = useNavigate();
  const task = tasks.find((t) => t.id === taskId) || tasks[0];
  const status =
    task.id === "fundraising-poster" && flowStatus !== "open"
      ? { applied: "Open", assigned: "Assigned", submitted: "Submitted", completed: "Completed" }[
      flowStatus
      ] || "Open"
      : task.status;
  function complete() {
    setFlowStatus("completed");
    navigate("/records/BRU-2025-0148/print");
  }
  let action: ReactNode;
  if (role === "ngo") {
    action =
      flowStatus === "submitted" ? (
        <Button variant="gold" onClick={complete}>
          <CheckCircle2 size={18} /> Mark complete
        </Button>
      ) : (
        <Link className="btn btn-primary" to={`/tasks/${task.id}/applicants`}>
          <Users size={18} /> View applicants
        </Link>
      );
  } else if (flowStatus === "assigned") {
    action = (
      <Link className="btn btn-gold" to={`/tasks/${task.id}/upload`}>
        <Upload size={18} /> Upload work
      </Link>
    );
  } else if (flowStatus === "submitted") {
    action = <Button disabled>Work submitted</Button>;
  } else if (flowStatus === "completed") {
    action = (
      <Link className="btn btn-gold" to="/records/BRU-2025-0148/print">
        <FileCheck2 size={18} /> View record
      </Link>
    );
  } else if (flowStatus === "applied") {
    action = (
      <Button disabled>
        <Check size={18} /> Applied
      </Button>
    );
  } else {
    action = (
      <Link className="btn btn-gold" to={`/tasks/${task.id}/apply`}>
        Apply for this task <ArrowRight size={18} />
      </Link>
    );
  }
  return (
    <section className="page section">
      <div className="breadcrumbs">
        <Link to="/tasks">Tasks</Link>
        <span>/</span>
        <span>{task.title}</span>
      </div>
      <div className="detail-layout">
        <article className="detail-main">
          <div className="detail-title">
            <div>
              <StatusBadge status={status} />
              <h1>{task.title}</h1>
              <p>
                <Building2 size={17} /> {task.ngo}
              </p>
            </div>
            <button className="icon-btn" aria-label="More options">
              <MoreHorizontal />
            </button>
          </div>
          <div className="detail-meta">
            <div>
              <Clock3 />
              <span>
                <small>Time needed</small>
                <b>{task.hours} hours</b>
              </span>
            </div>
            <div>
              <MapPin />
              <span>
                <small>Location</small>
                <b>{task.location}</b>
              </span>
            </div>
          </div>
          <h2>About this task</h2>
          <p>{task.description}</p>
          <h2>What you’ll deliver</h2>
          <ul className="tick-list">
            <li>
              <Check /> One print-ready A4 PDF poster
            </li>
            <li>
              <Check /> One social-media PNG version
            </li>
            <li>
              <Check /> Editable Canva link or source file
            </li>
          </ul>
          <h2>Skills that fit</h2>
          <div className="tag-row">
            {task.skills.map((s) => (
              <span className="tag" key={s}>
                {s}
              </span>
            ))}
          </div>
          <div className="comments">
            <h2>
              <MessageCircle /> Questions & comments <span>2</span>
            </h2>
            <Comment initials="AM" name="Ama Mensah" time="2 days ago">
              Will the NGO provide the campaign photos and logo files?
            </Comment>
            <Comment initials="KG" name="Kasoa Girls Empowerment Initiative" time="1 day ago" ngo>
              Yes, we’ll share a folder with approved photos, our logo and the final copy.
            </Comment>
            <div className="comment-input">
              <div className="avatar">AM</div>
              <label>
                <span className="sr-only">Add a comment</span>
                <input placeholder="Ask a question or add a comment…" />
              </label>
              <Button>Post</Button>
            </div>
          </div>
        </article>
        <aside className="detail-side">
          <div className="action-card">
            <div className="action-hours">
              <strong>{task.hours}</strong>
              <span>
                volunteer
                <br />
                hours
              </span>
            </div>
            <p>A focused task with a clear deliverable and verified impact.</p>
            {action}
            {flowStatus === "applied" && role !== "ngo" && (
              <button
                className="demo-next"
                onClick={() => {
                  setRole("ngo");
                  navigate(`/tasks/${task.id}/applicants`);
                }}
              >
                Continue demo as NGO <ArrowRight size={15} />
              </button>
            )}
            <small>Applications are reviewed by the NGO.</small>
          </div>
          <div className="ngo-card">
            <div className="ngo-icon large">
              <Building2 />
            </div>
            <div>
              <small>Posted by</small>
              <h3>{task.ngo}</h3>
              <p>
                <MapPin size={15} /> {task.location}
              </p>
              <span className="verified">
                <ShieldCheck size={15} /> Verified NGO
              </span>
            </div>
          </div>
        </aside>
      </div>
    </section>
  );
}

function Comment({
  initials,
  name,
  time,
  ngo,
  children,
}: {
  initials: string;
  name: string;
  time: string;
  ngo?: boolean;
  children: ReactNode;
}) {
  return (
    <div className={`comment ${ngo ? "ngo-comment" : ""}`}>
      <div className="avatar">{initials}</div>
      <div>
        <p className="comment-meta">
          <b>{name}</b>
          {ngo && <span>NGO</span>}
          <small>{time}</small>
        </p>
        <p>{children}</p>
      </div>
    </div>
  );
}

function Apply() {
  const { setFlowStatus, setRole } = useApp();
  const navigate = useNavigate();
  function submit(e: FormEvent) {
    e.preventDefault();
    setRole("student");
    setFlowStatus("applied");
    navigate("/tasks/fundraising-poster");
  }
  return (
    <section className="page narrow section">
      <div className="breadcrumbs">
        <Link to="/tasks/fundraising-poster">Design a fundraising poster</Link>
        <span>/</span>
        <span>Apply</span>
      </div>
      <PageHead
        eyebrow="Student application"
        title="Tell the NGO why you’re a good fit"
        text="Keep it brief and specific. Your profile and listed skills will be included."
      />
      <form className="form-card" onSubmit={submit}>
        <div className="application-summary">
          <div className="ngo-icon">
            <Building2 />
          </div>
          <div>
            <b>Design a fundraising poster</b>
            <span>Kasoa Girls Empowerment Initiative · 4 hours</span>
          </div>
        </div>
        <div className="field">
          <label htmlFor="motivation">Why would you like to help? *</label>
          <textarea
            id="motivation"
            rows={5}
            defaultValue="I enjoy creating clear, engaging visuals and have designed posters for two Ashesi student clubs. I can deliver both print and social formats within three days."
          />
          <small>148 / 500 characters</small>
        </div>
        <div className="field">
          <label htmlFor="availability">When can you complete this task? *</label>
          <select id="availability">
            <option>Within 3 days</option>
            <option>Within 5 days</option>
            <option>Within 1 week</option>
          </select>
        </div>
        <Flash type="info">
          Your email address stays private until the NGO accepts your application.
        </Flash>
        <div className="button-row">
          <Link className="btn btn-outline" to="/tasks/fundraising-poster">
            Cancel
          </Link>
          <Button type="submit" variant="gold">
            Send application <ArrowRight size={18} />
          </Button>
        </div>
      </form>
    </section>
  );
}

function Applicants() {
  const { setFlowStatus, setRole } = useApp();
  const navigate = useNavigate();
  const [rejected, setRejected] = useState(false);
  function accept() {
    setFlowStatus("assigned");
    setRole("student");
    navigate("/tasks/fundraising-poster");
  }
  return (
    <section className="page section">
      <PageHead
        eyebrow="Design a fundraising poster"
        title="Applicants"
        text="Review each student’s skills, note and availability."
        actions={<StatusBadge status="Open" />}
      />
      <div className="applicant-summary">
        <div>
          <strong>3</strong>
          <span>applications</span>
        </div>
        <p>
          <Clock3 /> Select one student to assign this task.
        </p>
      </div>
      <div className="applicant-list">
        <Applicant
          name="Ama Mensah"
          course="BSc Computer Science · Ashesi University"
          skills={["Graphic design", "Canva", "Social media"]}
          note="I enjoy creating clear, engaging visuals and have designed posters for two Ashesi student clubs."
          onAccept={accept}
          onReject={() => setRejected(true)}
        />
        {!rejected && (
          <Applicant
            name="Esi Nyarko"
            course="BBA · Ashesi University"
            skills={["Canva", "Writing"]}
            note="I support communications for the campus women’s network and would love to contribute."
            onReject={() => setRejected(true)}
          />
        )}
        <Applicant
          name="Kwame Boakye"
          course="BSc MIS · Ashesi University"
          skills={["Graphic design", "Figma"]}
          note="I can create a polished visual system and deliver source files for future edits."
        />
      </div>
    </section>
  );
}

function Applicant({
  name,
  course,
  skills,
  note,
  onAccept,
  onReject,
}: {
  name: string;
  course: string;
  skills: string[];
  note: string;
  onAccept?: () => void;
  onReject?: () => void;
}) {
  return (
    <article className="applicant">
      <div className="avatar avatar-lg">
        {name
          .split(" ")
          .map((n) => n[0])
          .join("")}
      </div>
      <div className="applicant-body">
        <h2>{name}</h2>
        <p className="muted">{course}</p>
        <div className="tag-row">
          {skills.map((s) => (
            <span className="tag" key={s}>
              {s}
            </span>
          ))}
        </div>
        <blockquote>“{note}”</blockquote>
        <p className="availability">
          <CheckCircle2 /> Available to complete within 3 days
        </p>
      </div>
      <div className="applicant-actions">
        {onAccept && (
          <Button variant="gold" onClick={onAccept}>
            <Check /> Accept
          </Button>
        )}
        <Button variant="outline" onClick={onReject}>
          <X /> Reject
        </Button>
      </div>
    </article>
  );
}

function Deliverable() {
  const { setFlowStatus, setRole } = useApp();
  const navigate = useNavigate();
  const [file, setFile] = useState(false);
  function submit(e: FormEvent) {
    e.preventDefault();
    setFlowStatus("submitted");
    setRole("ngo");
    navigate("/tasks/fundraising-poster");
  }
  return (
    <section className="page narrow section">
      <PageHead
        eyebrow="Assigned task"
        title="Upload your finished work"
        text="Design a fundraising poster for Kasoa Girls Empowerment Initiative"
      />
      <form className="form-card" onSubmit={submit}>
        <div className="upload-box">
          {file ? (
            <>
              <FileCheck2 />
              <b>kgei-fundraising-poster.zip</b>
              <span>4.2 MB · Ready to upload</span>
              <button type="button" onClick={() => setFile(false)}>
                Remove
              </button>
            </>
          ) : (
            <>
              <Upload />
              <b>Drag and drop your file here</b>
              <span>or</span>
              <Button variant="outline" onClick={() => setFile(true)}>
                Choose file
              </Button>
              <small>PDF, DOCX, XLSX, PPTX, ZIP, PNG or JPG · Max 10 MB</small>
            </>
          )}
        </div>
        <div className="field">
          <label htmlFor="delivery-note">Note to the NGO *</label>
          <textarea
            id="delivery-note"
            rows={4}
            defaultValue="Hello! I’ve included the print-ready PDF, social PNG and an editable Canva link in the notes file. I hope the campaign goes brilliantly."
          />
        </div>
        <Flash type="info">
          The NGO can download your file, review it and mark the task complete.
        </Flash>
        <Button type="submit" variant="gold" disabled={!file} className="btn-block">
          Submit finished work <Upload size={18} />
        </Button>
      </form>
    </section>
  );
}

function PostTask() {
  const [saved, setSaved] = useState(false);
  return (
    <section className="page narrow section">
      <PageHead
        eyebrow="NGO workspace"
        title={saved ? "Edit task" : "Post a new task"}
        text="Keep the scope focused so a student can deliver useful work in 2–10 hours."
      />
      {saved && (
        <Flash type="success">Draft saved. Review the details below before publishing.</Flash>
      )}
      <form
        className="form-card"
        onSubmit={(e) => {
          e.preventDefault();
          setSaved(true);
        }}
      >
        <Field
          label="Task title *"
          placeholder="e.g. Design a fundraising poster"
          error={saved ? undefined : undefined}
        />
        <div className="field">
          <label htmlFor="task-description">Description *</label>
          <textarea
            id="task-description"
            rows={5}
            placeholder="Explain the context, what help you need and what a successful result looks like."
          />
          <small>Be clear about the final deliverable.</small>
        </div>
        <div className="field">
          <label htmlFor="task-hours">Estimated hours *</label>
          <input id="task-hours" type="number" min="2" max="10" defaultValue="4" />
          <small>Tasks must take between 2 and 10 hours.</small>
        </div>
        <SkillChecks />
        <div className="button-row">
          <Button variant="outline" onClick={() => setSaved(true)}>
            Save draft
          </Button>
          <Button type="submit" variant="gold">
            Publish task <ArrowRight size={18} />
          </Button>
        </div>
      </form>
    </section>
  );
}

function StudentDashboard() {
  return (
    <section className="page section">
      <PageHead
        eyebrow="Student dashboard"
        title="Welcome back, Ama"
        text="Track your applications and volunteer impact."
        actions={
          <Link className="btn btn-gold" to="/tasks">
            Find another task
          </Link>
        }
      />
      <div className="stat-grid">
        <Stat icon={<Clock3 />} value="18" label="Volunteer hours" />
        <Stat icon={<FileText />} value="4" label="Applications" />
        <Stat icon={<CheckCircle2 />} value="3" label="Tasks completed" />
        <Stat icon={<FileCheck2 />} value="3" label="Verified records" />
      </div>
      <div className="panel">
        <div className="panel-head">
          <h2>My applications</h2>
          <Link to="/records">View records</Link>
        </div>
        <div className="responsive-table">
          <table>
            <thead>
              <tr>
                <th>Task</th>
                <th>NGO</th>
                <th>Hours</th>
                <th>Status</th>
                <th />
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <b>Design a fundraising poster</b>
                </td>
                <td>Kasoa Girls Empowerment Initiative</td>
                <td>4</td>
                <td>
                  <StatusBadge status="Assigned" />
                </td>
                <td>
                  <Link to="/tasks/fundraising-poster">View</Link>
                </td>
              </tr>
              <tr>
                <td>
                  <b>Social media calendar</b>
                </td>
                <td>Volta Green Schools</td>
                <td>5</td>
                <td>
                  <StatusBadge status="Completed" />
                </td>
                <td>
                  <Link to="/records">Record</Link>
                </td>
              </tr>
              <tr>
                <td>
                  <b>Newsletter proofread</b>
                </td>
                <td>HopeWorks Kumasi</td>
                <td>3</td>
                <td>
                  <StatusBadge status="Submitted" />
                </td>
                <td>
                  <Link to="/tasks/impact-report">View</Link>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  );
}

function Records() {
  return (
    <section className="page section">
      <PageHead
        eyebrow="Verified impact"
        title="My volunteer records"
        text="Download or print confirmation of every completed BridgeUp task."
      />
      <div className="records-list">
        {[
          ["Social media calendar", "Volta Green Schools", "5", "14 May 2025", "BRU-2025-0148"],
          ["Edit a grant application", "HopeWorks Kumasi", "7", "03 April 2025", "BRU-2025-0102"],
          [
            "Data entry for reading club",
            "Tamale Youth Literacy Project",
            "6",
            "18 March 2025",
            "BRU-2025-0084",
          ],
        ].map(([task, ngo, hours, date, code]) => (
          <article className="record-row" key={code}>
            <span className="record-icon">
              <FileCheck2 />
            </span>
            <div>
              <h2>{task}</h2>
              <p>{ngo}</p>
              <div>
                <span>
                  <Clock3 /> {hours} hours
                </span>
                <span>{date}</span>
                <span>{code}</span>
              </div>
            </div>
            <Link className="btn btn-outline" to={`/records/${code}/print`}>
              <Download size={17} /> View record
            </Link>
          </article>
        ))}
      </div>
    </section>
  );
}

function VolunteerRecord() {
  return (
    <div className="record-page">
      <div className="print-actions">
        <Link className="btn btn-outline" to="/records">
          ← Back to records
        </Link>
        <button className="btn btn-primary" onClick={() => window.print()}>
          <Download size={17} /> Print / save PDF
        </button>
      </div>
      <article className="certificate">
        <div className="cert-border">
          <Logo />
          <p className="cert-kicker">Verified volunteer record</p>
          <h1>Certificate of Community Contribution</h1>
          <p className="cert-lead">This record proudly confirms that</p>
          <h2>Ama Mensah</h2>
          <p>successfully completed the skills-based volunteer task</p>
          <h3>“Design a fundraising poster”</h3>
          <div className="cert-details">
            <div>
              <span>For</span>
              <b>Kasoa Girls Empowerment Initiative</b>
            </div>
            <div>
              <span>Volunteer time</span>
              <b>4 hours</b>
            </div>
            <div>
              <span>Completion date</span>
              <b>20 May 2025</b>
            </div>
          </div>
          <div className="cert-confirm">
            <ShieldCheck />
            <div>
              <b>Confirmed by the NGO</b>
              <span>Abena Owusu · Programme Director</span>
            </div>
          </div>
          <div className="cert-footer">
            <span>
              Record code
              <br />
              <b>BRU-2025-0148</b>
            </span>
            <div className="cert-seal">
              <Handshake />
              <small>VERIFIED</small>
            </div>
            <span>
              Issued by
              <br />
              <b>BridgeUp Ghana</b>
            </span>
          </div>
        </div>
      </article>
    </div>
  );
}

function NgoDashboard() {
  const bars = [38, 58, 44, 72, 61, 88];
  return (
    <section className="page section">
      <PageHead
        eyebrow="NGO dashboard"
        title="Your community impact"
        text="Kasoa Girls Empowerment Initiative"
        actions={
          <Link className="btn btn-gold" to="/post-task">
            <Plus size={18} /> Post a task
          </Link>
        }
      />
      <div className="stat-grid">
        <Stat icon={<FileText />} value="8" label="Tasks posted" note="+2 this month" />
        <Stat icon={<CheckCircle2 />} value="6" label="Completed" note="75% completion" />
        <Stat icon={<Clock3 />} value="31" label="Hours received" note="Worth of skilled help" />
        <Stat icon={<Users />} value="9" label="Volunteers helped" note="Across 3 universities" />
      </div>
      <div className="dashboard-grid">
        <div className="panel chart-panel">
          <div className="panel-head">
            <div>
              <h2>Volunteer hours received</h2>
              <p>Last 6 months</p>
            </div>
            <Button variant="soft">
              6 months <ChevronDown size={15} />
            </Button>
          </div>
          <div className="bar-chart">
            {bars.map((height, i) => (
              <div key={i}>
                <span style={{ height: `${height}%` }} />
                <small>{["Dec", "Jan", "Feb", "Mar", "Apr", "May"][i]}</small>
              </div>
            ))}
          </div>
        </div>
        <div className="panel activity">
          <div className="panel-head">
            <h2>Recent activity</h2>
            <button className="text-link">View all</button>
          </div>
          {[
            [<Upload />, "Ama uploaded finished work", "Fundraising poster · 2h ago"],
            [<UserCheck />, "New application from Esi", "Donor spreadsheet · Yesterday"],
            [<CheckCircle2 />, "Task marked complete", "Impact report · 3 days ago"],
          ].map(([icon, title, meta]) => (
            <div className="activity-row" key={String(title)}>
              <span>{icon}</span>
              <div>
                <b>{title}</b>
                <small>{meta}</small>
              </div>
            </div>
          ))}
        </div>
      </div>
      <div className="panel">
        <div className="panel-head">
          <h2>Tasks by status</h2>
          <Link to="/tasks">Manage tasks</Link>
        </div>
        <div className="status-counts">
          <div>
            <StatusBadge status="Open" />
            <b>2</b>
          </div>
          <div>
            <StatusBadge status="Assigned" />
            <b>1</b>
          </div>
          <div>
            <StatusBadge status="Submitted" />
            <b>1</b>
          </div>
          <div>
            <StatusBadge status="Completed" />
            <b>6</b>
          </div>
        </div>
      </div>
    </section>
  );
}

function Profile() {
  const { role } = useApp();
  const ngo = role === "ngo";
  const [saved, setSaved] = useState(false);
  return (
    <section className="page narrow section">
      <PageHead
        eyebrow="Your account"
        title="Profile"
        text="Keep your details current so every connection starts with confidence."
      />
      {saved && <Flash type="success">Your profile changes have been saved.</Flash>}
      <form
        className="form-card"
        onSubmit={(e) => {
          e.preventDefault();
          setSaved(true);
        }}
      >
        <div className="photo-upload">
          <div className="avatar avatar-xl">{ngo ? "KG" : "AM"}</div>
          <div>
            <b>Profile photo</b>
            <p>JPG or PNG · Max 2 MB</p>
            <Button variant="outline">
              <Upload size={17} /> Change photo
            </Button>
          </div>
        </div>
        <div className="form-grid">
          <Field
            label={ngo ? "Organisation name" : "Full name"}
            defaultValue={ngo ? "Kasoa Girls Empowerment Initiative" : "Ama Mensah"}
          />
          <Field
            label="Email address"
            type="email"
            defaultValue={ngo ? "hello@kgei.org" : "ama.mensah@ashesi.edu.gh"}
          />
          <Field
            label={ngo ? "Location" : "University"}
            defaultValue={ngo ? "Kasoa, Central Region" : "Ashesi University"}
          />
          <Field
            label={ngo ? "Website" : "Programme"}
            defaultValue={ngo ? "https://kgei.org" : "BSc Computer Science"}
          />
          {!ngo && <SkillChecks />}
          {ngo && (
            <div className="field field-full">
              <label htmlFor="profile-about">About your organisation</label>
              <textarea
                id="profile-about"
                rows={4}
                defaultValue="We equip girls in the Kasoa area with mentorship, learning resources and practical leadership opportunities."
              />
            </div>
          )}
        </div>
        <Button type="submit" variant="gold">
          Save changes
        </Button>
      </form>
    </section>
  );
}

function AdminApprovals() {
  const [approved, setApproved] = useState<string[]>([]);
  const pending = [
    ["Northern Women in Tech", "Tamale, Northern Region", "hello@nwit.org", "12 May 2025"],
    ["Bright Future Readers", "Ho, Volta Region", "team@brightreaders.org", "11 May 2025"],
    ["Green Coast Ghana", "Elmina, Central Region", "info@greencoast.org", "09 May 2025"],
  ].filter(([name]) => !approved.includes(name));
  return (
    <section className="page section">
      <PageHead
        eyebrow="Admin workspace"
        title="NGO approvals"
        text="Review new organisations before they join the BridgeUp community."
        actions={<span className="pending-pill">{pending.length} pending</span>}
      />
      {approved.length > 0 && (
        <Flash type="success">{approved.at(-1)} was approved and can now log in.</Flash>
      )}
      <div className="panel">
        <div className="responsive-table">
          <table>
            <thead>
              <tr>
                <th>Organisation</th>
                <th>Location</th>
                <th>Contact</th>
                <th>Submitted</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              {pending.map(([name, location, email, date]) => (
                <tr key={name}>
                  <td>
                    <b>{name}</b>
                    <small className="table-sub">Community development</small>
                  </td>
                  <td>{location}</td>
                  <td>{email}</td>
                  <td>{date}</td>
                  <td>
                    <div className="table-actions">
                      <Button variant="primary" onClick={() => setApproved([...approved, name])}>
                        <Check size={16} /> Approve
                      </Button>
                      <Button variant="danger">
                        <X size={16} /> Reject
                      </Button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
        {!pending.length && (
          <EmptyState
            icon={<CheckCircle2 />}
            title="All caught up"
            text="There are no NGO accounts waiting for review."
          />
        )}
      </div>
    </section>
  );
}

function UsersPage() {
  return (
    <section className="page section">
      <PageHead
        eyebrow="Admin workspace"
        title="Users"
        text="Review active BridgeUp students and NGO partners."
      />
      <div className="task-toolbar">
        <label className="search-box">
          <Search />
          <input placeholder="Search users" aria-label="Search users" />
        </label>
        <Button variant="outline">
          <Filter size={17} /> Role: All
        </Button>
      </div>
      <div className="panel responsive-table">
        <table>
          <thead>
            <tr>
              <th>User</th>
              <th>Role</th>
              <th>Organisation</th>
              <th>Status</th>
              <th>Joined</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <b>Ama Mensah</b>
                <small className="table-sub">ama.mensah@ashesi.edu.gh</small>
              </td>
              <td>Student</td>
              <td>Ashesi University</td>
              <td>
                <StatusBadge status="Open" />
              </td>
              <td>18 Feb 2025</td>
            </tr>
            <tr>
              <td>
                <b>Abena Owusu</b>
                <small className="table-sub">hello@kgei.org</small>
              </td>
              <td>NGO</td>
              <td>Kasoa Girls Empowerment Initiative</td>
              <td>
                <StatusBadge status="Completed" />
              </td>
              <td>03 Jan 2025</td>
            </tr>
            <tr>
              <td>
                <b>Kojo Asare</b>
                <small className="table-sub">kojo@ashesi.edu.gh</small>
              </td>
              <td>Student</td>
              <td>Ashesi University</td>
              <td>
                <StatusBadge status="Open" />
              </td>
              <td>24 Mar 2025</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  );
}

function Impact() {
  return (
    <section className="page section">
      <PageHead
        eyebrow="Admin analytics"
        title="BridgeUp impact"
        text="A clear view of partnerships and skilled volunteering across the platform."
        actions={
          <Button variant="outline">
            <Download size={17} /> Export report
          </Button>
        }
      />
      <div className="stat-grid impact-stats">
        <Stat icon={<FileText />} value="174" label="Tasks posted" note="+18 this month" />
        <Stat icon={<CheckCircle2 />} value="128" label="Tasks completed" note="73.6% completion" />
        <Stat icon={<Clock3 />} value="642" label="Volunteer hours" note="+96 this month" />
        <Stat icon={<Building2 />} value="36" label="NGOs joined" note="22 active this month" />
        <Stat
          icon={<GraduationCap />}
          value="214"
          label="Students signed up"
          note="68 have completed a task"
        />
      </div>
      <div className="dashboard-grid">
        <div className="panel chart-panel">
          <div className="panel-head">
            <div>
              <h2>Tasks posted vs completed</h2>
              <p>January–May 2025</p>
            </div>
            <span className="legend">
              <i /> Posted <i /> Completed
            </span>
          </div>
          <div className="double-bars">
            {[28, 36, 45, 58, 67].map((v, i) => (
              <div key={i}>
                <span style={{ height: `${v}%` }} />
                <span style={{ height: `${v - 10}%` }} />
                <small>{["Jan", "Feb", "Mar", "Apr", "May"][i]}</small>
              </div>
            ))}
          </div>
        </div>
        <div className="panel sdg-metric">
          <span className="sdg-number small">17</span>
          <h2>Partnership depth</h2>
          <strong>61%</strong>
          <p>
            of active NGOs have posted a second task — a strong sign that student partnerships are
            useful and repeatable.
          </p>
          <div className="progress">
            <span style={{ width: "61%" }} />
          </div>
          <small>Target for 2025: 70%</small>
        </div>
      </div>
    </section>
  );
}

function About() {
  const team = [
    ["Jacklyn", "Project strategy"],
    ["Tapiwa", "Research & content"],
    ["Serge", "UX & development"],
    ["Nasir", "Data & testing"],
  ];
  return (
    <>
      <section className="about-hero">
        <div>
          <p className="eyebrow">About BridgeUp</p>
          <h1>Talent is everywhere. Opportunity to contribute should be too.</h1>
          <p>
            We’re building a practical bridge between Ghana’s student talent and the organisations
            solving local challenges every day.
          </p>
        </div>
      </section>
      <section className="section story-grid">
        <div>
          <p className="eyebrow">The problem</p>
          <h2>Small organisations often need specific help, not another big programme.</h2>
        </div>
        <div>
          <p>
            Many local NGOs have important work stalled by a missing poster, an untidy spreadsheet
            or an unfinished report. At the same time, students want real experience and credible
            ways to serve.
          </p>
          <p>
            BridgeUp breaks the gap into short, clearly scoped tasks — useful to NGOs, achievable
            for students and verified when complete.
          </p>
        </div>
      </section>
      <section className="section sdg-grid">
        <div className="sdg-feature">
          <span className="sdg-number">17</span>
          <div>
            <p className="eyebrow">Primary goal</p>
            <h2>SDG 17 · Partnerships for the Goals</h2>
            <h3>Target 17.17</h3>
            <p>
              Encourage and promote effective public, public-private and civil-society partnerships,
              building on the experience and resourcing strategies of partnerships.
            </p>
          </div>
        </div>
        <div className="mini-sdgs">
          <div>
            <b>1</b>
            <span>No poverty</span>
          </div>
          <div>
            <b>4</b>
            <span>Quality education</span>
          </div>
          <div>
            <b>8</b>
            <span>Decent work</span>
          </div>
        </div>
      </section>
      <section className="section team">
        <div className="section-heading">
          <p className="eyebrow">The team</p>
          <h2>Built by four students who believe in useful work</h2>
        </div>
        <div className="team-grid">
          {team.map(([name, role], i) => (
            <article key={name}>
              <div
                className={`team-photo team-${i}`}
                role="img"
                aria-label={`Photo placeholder for ${name}`}
              >
                {name[0]}
              </div>
              <h3>{name}</h3>
              <p>{role}</p>
            </article>
          ))}
        </div>
      </section>
    </>
  );
}

function Stat({
  icon,
  value,
  label,
  note,
}: {
  icon: ReactNode;
  value: string;
  label: string;
  note?: string;
}) {
  return (
    <div className="stat-card">
      <span>{icon}</span>
      <div>
        <strong>{value}</strong>
        <b>{label}</b>
        {note && <small>{note}</small>}
      </div>
    </div>
  );
}

function Flash({ type, children }: { type: "success" | "error" | "info"; children: ReactNode }) {
  const icons = { success: <CheckCircle2 />, error: <XCircle />, info: <ShieldCheck /> };
  return (
    <div className={`flash flash-${type}`}>
      {icons[type]}
      <span>{children}</span>
    </div>
  );
}

function EmptyState({
  icon,
  title,
  text,
  action,
  onAction,
}: {
  icon: ReactNode;
  title: string;
  text: string;
  action?: string;
  onAction?: () => void;
}) {
  return (
    <div className="empty-state">
      <span>{icon}</span>
      <h2>{title}</h2>
      <p>{text}</p>
      {action && (
        <Button variant="outline" onClick={onAction}>
          {action}
        </Button>
      )}
    </div>
  );
}
